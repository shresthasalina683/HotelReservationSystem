<?php
// admin/ajax/check_availability.php
require_once('../inc/db_config.php');
require_once('../../inc/frontend.php');

// **SHUTDOWN CHECK - ADD THIS AT THE TOP**
// Check if site is in shutdown mode
$settings = getSettings();
if($settings && isset($settings['shutdown']) && $settings['shutdown'] == 1) {
    echo '<div class="col-12">
            <div class="alert alert-warning text-center p-5">
                <i class="bi bi-exclamation-triangle" style="font-size: 48px;"></i>
                <h4 class="mt-3">Site Under Maintenance</h4>
                <p class="mb-0">Room availability check is temporarily disabled.</p>
            </div>
          </div>';
    exit;
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set header to prevent caching
header('Cache-Control: no-cache, must-revalidate');
header('Content-Type: text/html; charset=utf-8');

// Check database connection
if (!isset($con) || !$con) {
    echo '<div class="col-12">
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> Database connection failed
            </div>
          </div>';
    exit;
}

if (isset($_POST['check_availability'])) {
    
    // Get and sanitize inputs
    $check_in = mysqli_real_escape_string($con, $_POST['check_in']);
    $check_out = mysqli_real_escape_string($con, $_POST['check_out']);
    $adults = (int)$_POST['adults'];
    $children = isset($_POST['children']) ? (int)$_POST['children'] : 0;
    
    // Validate inputs
    if (empty($check_in) || empty($check_out)) {
        echo '<div class="col-12">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-circle"></i> Please select both dates
                </div>
              </div>';
        exit;
    }
    
    $check_in_timestamp = strtotime($check_in);
    $check_out_timestamp = strtotime($check_out);
    
    if ($check_out_timestamp <= $check_in_timestamp) {
        echo '<div class="col-12">
                <div class="alert alert-danger">
                    <i class="bi bi-calendar-x"></i> Check-out must be after check-in
                </div>
              </div>';
        exit;
    }
    
    // Check if rooms table exists
    $table_check = mysqli_query($con, "SHOW TABLES LIKE 'rooms'");
    if (mysqli_num_rows($table_check) == 0) {
        echo '<div class="col-12">
                <div class="alert alert-warning">
                    <i class="bi bi-info-circle"></i> No rooms available in database
                </div>
              </div>';
        exit;
    }
    
    // Simple query to get all active rooms (for testing)
    $q = "SELECT * FROM rooms WHERE status = 1 ORDER BY price ASC";
    $result = mysqli_query($con, $q);
    
    if (!$result) {
        echo '<div class="col-12">
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle"></i> Query error: ' . mysqli_error($con) . '
                </div>
              </div>';
        exit;
    }
    
    // Display search criteria
    $nights = ceil(($check_out_timestamp - $check_in_timestamp) / (60 * 60 * 24));
    $check_in_display = date('d M Y', $check_in_timestamp);
    $check_out_display = date('d M Y', $check_out_timestamp);
    
    echo '<div class="col-12 mb-4">';
    echo '<div class="alert alert-info">';
    echo '<i class="bi bi-calendar-check me-2"></i>';
    echo '<strong>' . $check_in_display . ' to ' . $check_out_display . '</strong> ';
    echo '(' . $nights . ' nights) - ';
    echo $adults . ' Adult(s), ' . $children . ' Children';
    echo '</div></div>';
    
    if (mysqli_num_rows($result) > 0) {
        ?>
        <div class="col-12 mb-3">
            <h4 class="mb-3">
                <i class="bi bi-check-circle-fill text-success"></i> 
                Available Rooms (<?php echo mysqli_num_rows($result); ?> found)
            </h4>
        </div>
        <?php
        while ($room = mysqli_fetch_assoc($result)) {
            // Get room thumbnail
            $thumb = 'default-room.jpg';
            $thumb_q = "SELECT image FROM room_images WHERE room_id = {$room['id']} AND thumb = 1 LIMIT 1";
            $thumb_res = mysqli_query($con, $thumb_q);
            if ($thumb_res && mysqli_num_rows($thumb_res) > 0) {
                $thumb_row = mysqli_fetch_assoc($thumb_res);
                $thumb = $thumb_row['image'];
            }
            
            // FIXED: Use absolute path from web root
            $image_path = '/website/images/' . $thumb;
            $default_image = '/website/images/default-room.jpg';
            
            // Check if file exists on server
            $full_path = $_SERVER['DOCUMENT_ROOT'] . '/website/images/' . $thumb;
            if (!file_exists($full_path)) {
                $image_path = $default_image;
            }
            
            // Calculate total price for the stay
            $total_price = $room['price'] * $nights;
            ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm border-0 room-card">
                    <img src="<?php echo $image_path; ?>" 
                         class="card-img-top" 
                         style="height: 200px; object-fit: cover;" 
                         alt="<?php echo $room['name']; ?>"
                         onerror="this.onerror=null; this.src='<?php echo $default_image; ?>';">
                    
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $room['name']; ?></h5>
                        <h6 class="text-primary mb-3">
                            <?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?> 
                            <small class="text-muted">/night</small>
                        </h6>
                        
                        <div class="mb-3">
                            <span class="badge bg-light text-dark me-1">
                                <i class="bi bi-person"></i> Max <?php echo $room['adult_limit']; ?> Adults
                            </span>
                            <span class="badge bg-light text-dark">
                                <i class="bi bi-person-badge"></i> <?php echo $room['child_limit']; ?> Children
                            </span>
                        </div>
                        
                        <p class="card-text text-muted small">
                            <?php echo htmlspecialchars(substr($room['description'], 0, 100)); ?>...
                        </p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold text-success">
                                <?php echo getCurrencySymbol(); ?><?php echo number_format($total_price); ?> total
                            </span>
                            <a href="/website/room_details.php?id=<?php echo $room['id']; ?>" 
                               class="btn btn-sm btn-outline-dark">
                                View Details <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="col-12">
            <div class="alert alert-info text-center p-5">
                <i class="bi bi-calendar-x" style="font-size: 48px;"></i>
                <h4 class="mt-3">No Rooms Available</h4>
                <p class="mb-0">Please try different dates or contact us for assistance.</p>
            </div>
        </div>
        <?php
    }
} else {
    echo '<div class="col-12">
            <div class="alert alert-danger">
                <i class="bi bi-shield-exclamation"></i> Invalid request
            </div>
          </div>';
}
?>