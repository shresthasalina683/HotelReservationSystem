<?php
session_start();
require_once('admin/inc/db_config.php');
require_once('inc/frontend.php');

// Get room ID from URL
$room_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// **SHUTDOWN CHECK - ADD THIS AT THE TOP**
// Check if site is in shutdown mode
$settings = getSettings();
if($settings && isset($settings['shutdown']) && $settings['shutdown'] == 1) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Site Under Maintenance - HYATT HOTEL</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <?php require('inc/links.php'); ?>
        <style>
            :root {
                --teal: #2c3e50;
                --dark-teal: #1a252f;
            }
            .maintenance-box {
                max-width: 600px;
                margin: 100px auto;
                padding: 40px;
                background: white;
                border-radius: 10px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                text-align: center;
            }
            .maintenance-icon {
                font-size: 80px;
                color: #ffc107;
                margin-bottom: 20px;
            }
            .maintenance-box h1 {
                color: #333;
                margin-bottom: 15px;
            }
            .maintenance-box p {
                color: #666;
                margin-bottom: 25px;
                font-size: 18px;
            }
            .btn-back {
                background: var(--teal);
                color: white;
                padding: 12px 30px;
                border: none;
                border-radius: 5px;
                text-decoration: none;
                display: inline-block;
                transition: 0.3s;
            }
            .btn-back:hover {
                background: var(--dark-teal);
                color: white;
            }
        </style>
    </head>
    <body class="bg-light">
        <?php require('inc/header.php'); ?>
        
        <div class="container">
            <div class="maintenance-box">
                <i class="bi bi-exclamation-triangle maintenance-icon"></i>
                <h1>Site Under Maintenance</h1>
                <p>We are currently performing scheduled maintenance. Booking is temporarily disabled. Please check back later.</p>
                <a href="homepage.php" class="btn-back">
                    <i class="bi bi-house-door"></i> Return to Homepage
                </a>
            </div>
        </div>
        
        <?php require('inc/footer.php'); ?>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
    </html>
    <?php
    exit;
}

if($room_id == 0) {
    header('Location: rooms.php');
    exit;
}

// Get room details
$con = $GLOBALS['con'];
$q = "SELECT * FROM rooms WHERE id = ? AND status = 1";
$values = [$room_id];
$res = select_data($q, $values, 'i');

if(mysqli_num_rows($res) == 0) {
    header('Location: rooms.php');
    exit;
}

$room = mysqli_fetch_assoc($res);

// Get room images
$images_q = "SELECT * FROM room_images WHERE room_id = ?";
$images_res = select_data($images_q, [$room_id], 'i');

// Get room features
$features = getRoomFeatures($room_id);

// Get room facilities
$facilities = getRoomFacilities($room_id);

// Get review statistics
$stats_q = "SELECT 
            COUNT(*) as total_reviews,
            AVG(rating) as avg_rating,
            SUM(CASE WHEN rating = 5 THEN 1 ELSE 0 END) as five_star,
            SUM(CASE WHEN rating = 4 THEN 1 ELSE 0 END) as four_star,
            SUM(CASE WHEN rating = 3 THEN 1 ELSE 0 END) as three_star,
            SUM(CASE WHEN rating = 2 THEN 1 ELSE 0 END) as two_star,
            SUM(CASE WHEN rating = 1 THEN 1 ELSE 0 END) as one_star
            FROM rating_review 
            WHERE room_id = ?";
$stats_res = select_data($stats_q, [$room_id], 'i');
$stats = mysqli_fetch_assoc($stats_res);

$total_reviews = $stats['total_reviews'] ? $stats['total_reviews'] : 0;
$avg_rating = $stats['avg_rating'] ? round($stats['avg_rating'], 1) : 0;

// Check if user has any confirmed bookings for this room and which ones they've reviewed
$user_can_review = false;
$user_bookings = [];
$reviewed_booking_ids = [];

if(isset($_SESSION['user_id'])) {
    // Get all confirmed bookings for this room by this user
    $bookings_q = "SELECT id, check_in, check_out FROM booking_order 
                   WHERE user_id = ? AND room_id = ? 
                   AND booking_status = 'confirmed' 
                   ORDER BY id DESC";
    $bookings_values = [$_SESSION['user_id'], $room_id];
    $bookings_res = select_data($bookings_q, $bookings_values, 'ii');
    
    if ($bookings_res && mysqli_num_rows($bookings_res) > 0) {
        while($booking = mysqli_fetch_assoc($bookings_res)) {
            $user_bookings[] = $booking;
        }
        
        // Get IDs of bookings that already have reviews
        $booking_ids = array_column($user_bookings, 'id');
        $ids_string = implode(',', $booking_ids);
        
        $reviewed_q = "SELECT booking_id FROM rating_review 
                       WHERE user_id = ? AND room_id = ? AND booking_id IN ($ids_string)";
        $reviewed_values = [$_SESSION['user_id'], $room_id];
        $reviewed_res = select_data($reviewed_q, $reviewed_values, 'ii');
        
        if ($reviewed_res && mysqli_num_rows($reviewed_res) > 0) {
            while($reviewed = mysqli_fetch_assoc($reviewed_res)) {
                $reviewed_booking_ids[] = $reviewed['booking_id'];
            }
        }
        
        // User can review if they have at least one booking that hasn't been reviewed
        $user_can_review = count($user_bookings) > count($reviewed_booking_ids);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $room['name']; ?> - HYATT HOTEL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php require('inc/links.php'); ?>
    <style>
        :root {
            --teal: #2c3e50;
            --dark-teal: #1a252f;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        
        .h-font {
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        
        .custom-bg {
            background-color: var(--teal);
        }
        
        .custom-bg:hover {
            background-color: var(--dark-teal);
        }
        
        .btn-outline-dark {
            border-color: var(--teal);
            color: var(--teal);
        }
        
        .btn-outline-dark:hover {
            background-color: var(--teal);
            color: white;
        }
        
        .room-gallery {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #e5e5e5;
            background: white;
            padding: 15px;
        }
        
        .main-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e5e5;
            background-color: #f8f9fa;
        }
        
        .thumbnail-images {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            overflow-x: auto;
            padding-bottom: 10px;
        }
        
        .thumbnail {
            width: 100px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.3s;
            opacity: 0.7;
            background-color: #f8f9fa;
        }
        
        .thumbnail:hover, .thumbnail.active {
            border-color: var(--teal);
            opacity: 1;
        }
        
        .no-image {
            width: 100%;
            height: 450px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: white;
            font-size: 1.5rem;
            flex-direction: column;
        }
        
        .no-image i {
            font-size: 5rem;
            margin-bottom: 15px;
        }
        
        .feature-item, .facility-item {
            background: white;
            padding: 8px 18px;
            border-radius: 30px;
            margin: 0 8px 10px 0;
            display: inline-block;
            border: 1px solid #e5e5e5;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .feature-item:hover, .facility-item:hover {
            border-color: var(--teal);
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        
        .room-detail-box {
            background: white;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 20px;
            height: 100%;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .room-detail-box:hover {
            border-color: var(--teal);
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        
        .room-detail-box i {
            font-size: 28px;
            color: var(--teal);
            margin-bottom: 12px;
        }
        
        .room-detail-box h6 {
            font-weight: 600;
            color: #666;
            margin-bottom: 8px;
        }
        
        .room-detail-box p {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin: 0;
        }
        
        .price-tag {
            font-size: 42px;
            font-weight: 700;
            color: #28a745;
            line-height: 1.2;
        }
        
        .price-tag small {
            font-size: 16px;
            color: #666;
            font-weight: normal;
        }
        
        .btn-book {
            background: var(--teal);
            color: white;
            padding: 15px 30px;
            border: none;
            width: 100%;
            font-size: 18px;
            font-weight: 600;
            transition: 0.3s;
            border-radius: 5px;
        }
        
        .btn-book:hover {
            background: var(--dark-teal);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44,62,80,0.3);
        }
        
        .booking-card {
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            padding: 25px;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .review-card {
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            background: white;
            transition: 0.3s;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }
        
        .review-card:hover {
            border-color: var(--teal);
            transform: translateY(-3px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }
        
        .rating-stars i {
            font-size: 18px;
            margin-right: 2px;
        }
        
        .star-rating i {
            cursor: pointer;
            transition: 0.2s;
            font-size: 30px;
        }
        
        .star-rating i:hover {
            transform: scale(1.1);
            color: #ffc107 !important;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 15px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--teal);
        }
        
        .badge-custom {
            background: var(--teal);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
        }
        
        .progress-bar {
            background-color: #ffc107;
        }
        
        footer {
            background: var(--teal);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
            text-align: center;
        }
    </style>
</head>
<body class="bg-light">
    <?php require('inc/header.php'); ?>
    
<!-- Display Session Messages -->
<?php if(isset($_SESSION['success'])): ?>
    <div class="container mt-3">
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $_SESSION['success']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
    <div class="container mt-3">
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $_SESSION['error']; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

    <div class="container my-5">
        <!-- Back Button -->
        <div class="mb-4">
            <a href="rooms.php" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left"></i> Back to Rooms
            </a>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Room Images -->
                <div class="room-gallery">
                    <?php if($images_res && mysqli_num_rows($images_res) > 0): 
                        $first_image = mysqli_fetch_assoc($images_res);
                        mysqli_data_seek($images_res, 0); // Reset pointer
                        
                        $main_image_path = "/website/images/" . $first_image['image'];
                    ?>
                        <img id="mainImage" src="<?php echo $main_image_path; ?>" 
                             class="main-image" 
                             alt="<?php echo $room['name']; ?>"
                             onerror="this.onerror=null; this.src='/website/images/default-room.jpg';">
                        
                        <div class="thumbnail-images">
                            <?php while($img = mysqli_fetch_assoc($images_res)): 
                                $thumb_path = "/website/images/" . $img['image'];
                            ?>
                                <img src="<?php echo $thumb_path; ?>" 
                                     class="thumbnail <?php echo ($img['thumb'] == 1) ? 'active' : ''; ?>"
                                     onclick="changeImage('<?php echo $thumb_path; ?>')"
                                     alt="Thumbnail"
                                     onerror="this.onerror=null; this.src='/website/images/default-room.jpg';">
                            <?php endwhile; ?>
                        </div>
                    <?php else: ?>
                        <div class="no-image">
                            <i class="bi bi-image"></i>
                            <p>No images available for this room</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Room Title -->
                <h1 class="mb-3 h-font"><?php echo $room['name']; ?></h1>
                
                <!-- Room Details Grid -->
                <h4 class="section-title h-font">Room Details</h4>
                <div class="row g-3 mb-5">
                    <div class="col-md-4">
                        <div class="room-detail-box text-center">
                            <i class="bi bi-cash-stack"></i>
                            <h6>Price per Night</h6>
                            <p><?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="room-detail-box text-center">
                            <i class="bi bi-people"></i>
                            <h6>Adults</h6>
                            <p><?php echo $room['adult_limit']; ?> Max</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="room-detail-box text-center">
                            <i class="bi bi-person-badge"></i>
                            <h6>Children</h6>
                            <p><?php echo $room['child_limit']; ?> Max</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="room-detail-box text-center">
                            <i class="bi bi-door-open"></i>
                            <h6>Available Rooms</h6>
                            <p><?php echo $room['quantity']; ?></p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="room-detail-box text-center">
                            <i class="bi bi-arrows-fullscreen"></i>
                            <h6>Area</h6>
                            <p><?php echo isset($room['area']) ? $room['area'] : '350'; ?> sq ft</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="room-detail-box text-center">
                            <i class="bi bi-clock"></i>
                            <h6>Check-in Time</h6>
                            <p>2:00 PM</p>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <h4 class="section-title h-font">Description</h4>
                <p class="mb-5 lead"><?php echo nl2br($room['description']); ?></p>
                
                <!-- Features -->
                <?php if($features && mysqli_num_rows($features) > 0): ?>
                <h4 class="section-title h-font">Room Features</h4>
                <div class="mb-5">
                    <?php while($feature = mysqli_fetch_assoc($features)): ?>
                        <span class="feature-item">
                            <i class="bi bi-check-circle-fill text-success me-2"></i>
                            <?php echo $feature['name']; ?>
                        </span>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
                
                <!-- Facilities -->
                <?php if($facilities && mysqli_num_rows($facilities) > 0): ?>
                <h4 class="section-title h-font">Hotel Facilities</h4>
                <div class="mb-5">
                    <?php while($facility = mysqli_fetch_assoc($facilities)): ?>
                        <span class="facility-item">
                            <i class="bi bi-building text-primary me-2"></i>
                            <?php echo $facility['name']; ?>
                        </span>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
                
                <!-- Reviews Section -->
                <div class="mt-5" id="reviews-section">
                    <h4 class="section-title h-font">Guest Reviews</h4>
                    
                    <!-- Average Rating Summary -->
                    <?php if($total_reviews > 0): ?>
                    <div class="row mb-4 bg-white p-4 rounded shadow-sm">
                        <div class="col-md-4 text-center mb-3 mb-md-0">
                            <div class="display-1 fw-bold text-primary"><?php echo $avg_rating; ?></div>
                            <div class="rating-stars mb-2">
                                <?php
                                $full_stars = floor($avg_rating);
                                $half_star = ($avg_rating - $full_stars) >= 0.5;
                                $empty_stars = 5 - $full_stars - ($half_star ? 1 : 0);
                                
                                for($i=1; $i<=$full_stars; $i++) echo '<i class="bi bi-star-fill text-warning"></i>';
                                if($half_star) echo '<i class="bi bi-star-half text-warning"></i>';
                                for($i=1; $i<=$empty_stars; $i++) echo '<i class="bi bi-star text-warning"></i>';
                                ?>
                            </div>
                            <span class="badge-custom"><?php echo $total_reviews; ?> <?php echo $total_reviews == 1 ? 'Review' : 'Reviews'; ?></span>
                        </div>
                        <div class="col-md-8">
                            <?php
                            $ratings = [
                                '5' => $stats['five_star'] ?: 0,
                                '4' => $stats['four_star'] ?: 0,
                                '3' => $stats['three_star'] ?: 0,
                                '2' => $stats['two_star'] ?: 0,
                                '1' => $stats['one_star'] ?: 0
                            ];
                            
                            for($i=5; $i>=1; $i--):
                                $count = $ratings[$i];
                                $percentage = $total_reviews > 0 ? ($count / $total_reviews) * 100 : 0;
                            ?>
                            <div class="row align-items-center mb-2">
                                <div class="col-2"><?php echo $i; ?> Star</div>
                                <div class="col-8">
                                    <div class="progress">
                                        <div class="progress-bar" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                </div>
                                <div class="col-2"><?php echo $count; ?></div>
                            </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Write Review Section - Updated for multiple bookings -->
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($user_can_review): ?>
                            <div class="card border-0 shadow-sm mb-4 p-4">
                                <h5 class="mb-3 h-font">Write a Review</h5>
                                
                                <?php if(count($user_bookings) > count($reviewed_booking_ids)): ?>
                                    <div class="alert alert-info mb-3">
                                        <i class="bi bi-info-circle"></i> 
                                        You have <?php echo count($user_bookings) - count($reviewed_booking_ids); ?> booking(s) you haven't reviewed yet.
                                    </div>
                                <?php endif; ?>
                                
                                <form id="review_form">
                                    <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Select Booking to Review</label>
                                        <select name="booking_id" class="form-select" required>
                                            <option value="">-- Select a booking --</option>
                                            <?php foreach($user_bookings as $booking): 
                                                if(!in_array($booking['id'], $reviewed_booking_ids)): 
                                                    $check_in = date('d M Y', strtotime($booking['check_in']));
                                                    $check_out = date('d M Y', strtotime($booking['check_out']));
                                            ?>
                                                <option value="<?php echo $booking['id']; ?>">
                                                    Booking #<?php echo $booking['id']; ?> (<?php echo $check_in; ?> to <?php echo $check_out; ?>)
                                                </option>
                                            <?php endif; endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Your Rating</label>
                                        <div class="star-rating">
                                            <i class="bi bi-star fs-3 text-warning" data-rating="1"></i>
                                            <i class="bi bi-star fs-3 text-warning" data-rating="2"></i>
                                            <i class="bi bi-star fs-3 text-warning" data-rating="3"></i>
                                            <i class="bi bi-star fs-3 text-warning" data-rating="4"></i>
                                            <i class="bi bi-star fs-3 text-warning" data-rating="5"></i>
                                            <input type="hidden" name="rating" id="rating_value" value="0">
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Your Review</label>
                                        <textarea name="review" class="form-control" rows="4" 
                                                  placeholder="Share your experience with other guests..." required></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn custom-bg text-white">
                                        <i class="bi bi-send"></i> Submit Review
                                    </button>
                                </form>
                            </div>
                        <?php elseif(count($user_bookings) > 0): ?>
                            <div class="alert alert-success mb-4">
                                <i class="bi bi-check-circle-fill"></i> 
                                Thank you! You've reviewed all your stays at this room.
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info mb-4">
                                <i class="bi bi-info-circle-fill"></i> 
                                You can only review rooms you have booked and stayed in.
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-secondary mb-4">
                            <i class="bi bi-box-arrow-in-right"></i> 
                            <a href="#" data-bs-toggle="modal" data-bs-target="#LoginModal" class="alert-link">Login</a> to write a review.
                        </div>
                    <?php endif; ?>
                    
                    <!-- Display Reviews with booking info -->
                    <div class="reviews-list mt-4">
                        <h5 class="mb-3 h-font">All Reviews (<?php echo $total_reviews; ?>)</h5>
                        
                        <?php
                        $reviews_q = "SELECT rr.*, uc.name as user_name, bo.check_in, bo.check_out 
                                     FROM rating_review rr 
                                     JOIN user_cred uc ON rr.user_id = uc.id 
                                     JOIN booking_order bo ON rr.booking_id = bo.id
                                     WHERE rr.room_id = ? 
                                     ORDER BY rr.created_at DESC";
                        $reviews_res = select_data($reviews_q, [$room_id], 'i');
                        
                        if($reviews_res && mysqli_num_rows($reviews_res) > 0):
                            while($review = mysqli_fetch_assoc($reviews_res)):
                                $stay_date = date('M Y', strtotime($review['check_in']));
                        ?>
                        <div class="review-card">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <i class="bi bi-person-circle fs-5 me-2"></i>
                                    <span class="fw-bold"><?php echo htmlspecialchars($review['user_name']); ?></span>
                                    <small class="text-muted ms-2">Stayed: <?php echo $stay_date; ?></small>
                                </div>
                                <small class="text-muted"><?php echo date('d M Y', strtotime($review['created_at'])); ?></small>
                            </div>
                            <div class="rating-stars mb-2">
                                <?php for($i=1; $i<=5; $i++): ?>
                                    <i class="bi bi-star<?php echo ($i <= $review['rating']) ? '-fill' : ''; ?> text-warning"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-0"><?php echo htmlspecialchars($review['review']); ?></p>
                        </div>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <p class="text-muted">No reviews yet. Be the first to review this room!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Booking Sidebar -->
            <div class="col-lg-4">
                <div class="booking-card" style="position: sticky; top: 100px; align-self: flex-start;">
                    <h3 class="mb-4 h-font">Book This Room</h3>
                    <div class="price-tag mb-4"><?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?> <small>/night</small></div>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <!-- Logged in users see the booking form -->
                        <form id="booking_form" method="POST" action="process_booking.php">
                            <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Check-in Date</label>
                                <input type="date" name="check_in" class="form-control" 
                                       min="<?php echo date('Y-m-d'); ?>" 
                                       value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Check-out Date</label>
                                <input type="date" name="check_out" class="form-control" 
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" 
                                       value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>" required>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold">Adults</label>
                                    <select name="adults" class="form-select" required>
                                        <?php for($i=1; $i<=$room['adult_limit']; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($i==2) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold">Children</label>
                                    <select name="children" class="form-select">
                                        <?php for($i=0; $i<=$room['child_limit']; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($i==0) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4 p-3 bg-light rounded">
                                <label class="form-label fw-bold">Total Amount</label>
                                <h2 class="text-primary mb-0"><?php echo getCurrencySymbol(); ?><span id="total_amount"><?php echo $room['price']; ?></span></h2>
                                <input type="hidden" name="total_amount" id="total_amount_input" value="<?php echo $room['price']; ?>">
                            </div>
                            
                            <button type="submit" class="btn-book">
                                <i class="bi bi-calendar-check me-2"></i>BOOK NOW
                            </button>
                        </form>
                    <?php else: ?>
                        <!-- Non-logged in users see the booking form with login modal trigger -->
                        <form id="booking_form" method="POST" action="process_booking.php" onsubmit="return handleBookingSubmit(event)">
                            <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                            <input type="hidden" name="check_in" id="login_check_in" value="<?php echo date('Y-m-d'); ?>">
                            <input type="hidden" name="check_out" id="login_check_out" value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>">
                            <input type="hidden" name="adults" id="login_adults" value="2">
                            <input type="hidden" name="children" id="login_children" value="0">
                            <input type="hidden" name="total_amount" id="login_total_amount" value="<?php echo $room['price']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Check-in Date</label>
                                <input type="date" class="form-control" 
                                       min="<?php echo date('Y-m-d'); ?>" 
                                       value="<?php echo date('Y-m-d'); ?>" 
                                       onchange="document.getElementById('login_check_in').value = this.value; calculateTotalLogin();"
                                       id="login_check_in_display" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Check-out Date</label>
                                <input type="date" class="form-control" 
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" 
                                       value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>" 
                                       onchange="document.getElementById('login_check_out').value = this.value; calculateTotalLogin();"
                                       id="login_check_out_display" required>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="form-label fw-bold">Adults</label>
                                    <select class="form-select" onchange="document.getElementById('login_adults').value = this.value;" id="login_adults_display" required>
                                        <?php for($i=1; $i<=$room['adult_limit']; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($i==2) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-bold">Children</label>
                                    <select class="form-select" onchange="document.getElementById('login_children').value = this.value;" id="login_children_display">
                                        <?php for($i=0; $i<=$room['child_limit']; $i++): ?>
                                            <option value="<?php echo $i; ?>" <?php echo ($i==0) ? 'selected' : ''; ?>><?php echo $i; ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4 p-3 bg-light rounded">
                                <label class="form-label fw-bold">Total Amount</label>
                                <h2 class="text-primary mb-0"><?php echo getCurrencySymbol(); ?><span id="login_total_amount_display"><?php echo $room['price']; ?></span></h2>
                            </div>
                            
                            <button type="submit" class="btn-book">
                                <i class="bi bi-box-arrow-in-right me-2"></i>CONTINUE TO BOOK
                            </button>
                        </form>
                        
                        <p class="text-muted small text-center mb-0 mt-2">
                            <i class="bi bi-info-circle"></i> You'll be asked to login first
                        </p>
                    <?php endif; ?>
                    
                    <p class="text-muted small text-center mb-0 mt-3">
                        <i class="bi bi-shield-lock"></i> Secure booking • No payment now
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php require('inc/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
    
    <script>
        // Change main image when thumbnail is clicked
        function changeImage(src) {
            document.getElementById('mainImage').src = src;
            
            // Update active thumbnail
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active');
                if(thumb.src === src) {
                    thumb.classList.add('active');
                }
            });
        }
        
        // Calculate total price for logged-in users
        let checkIn = document.querySelector('input[name="check_in"]');
        let checkOut = document.querySelector('input[name="check_out"]');
        let pricePerNight = <?php echo $room['price']; ?>;
        
        function calculateTotal() {
            if(checkIn && checkOut && checkIn.value && checkOut.value) {
                let start = new Date(checkIn.value);
                let end = new Date(checkOut.value);
                let nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                
                if(nights > 0) {
                    let total = nights * pricePerNight;
                    document.getElementById('total_amount').textContent = total;
                    document.getElementById('total_amount_input').value = total;
                }
            }
        }
        
        if(checkIn && checkOut) {
            checkIn.addEventListener('change', function() {
                checkOut.min = this.value;
                calculateTotal();
            });
            
            checkOut.addEventListener('change', calculateTotal);
        }
        
        // Calculate total for non-logged in users
        function calculateTotalLogin() {
            let checkIn = document.getElementById('login_check_in_display');
            let checkOut = document.getElementById('login_check_out_display');
            
            if(checkIn && checkOut && checkIn.value && checkOut.value) {
                let start = new Date(checkIn.value);
                let end = new Date(checkOut.value);
                let nights = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                
                if(nights > 0) {
                    let total = nights * pricePerNight;
                    document.getElementById('login_total_amount_display').textContent = total;
                    document.getElementById('login_total_amount').value = total;
                }
            }
        }
        
        // Handle booking form for non-logged in users
        function handleBookingSubmit(event) {
            <?php if(!isset($_SESSION['login']) || $_SESSION['login'] != true): ?>
                event.preventDefault();
                
                // Show login modal
                var loginModal = new bootstrap.Modal(document.getElementById('LoginModal'));
                loginModal.show();
                
                // Store booking data in session storage
                let bookingData = {
                    room_id: '<?php echo $room_id; ?>',
                    check_in: document.getElementById('login_check_in_display').value,
                    check_out: document.getElementById('login_check_out_display').value,
                    adults: document.getElementById('login_adults_display').value,
                    children: document.getElementById('login_children_display').value,
                    total_amount: document.getElementById('login_total_amount').value
                };
                
                sessionStorage.setItem('pending_booking', JSON.stringify(bookingData));
                
                return false;
            <?php else: ?>
                return true;
            <?php endif; ?>
        }
        
        // Check for pending booking after login
        document.addEventListener('DOMContentLoaded', function() {
            <?php if(isset($_SESSION['login']) && $_SESSION['login'] == true): ?>
                let pendingBooking = sessionStorage.getItem('pending_booking');
                if(pendingBooking) {
                    let booking = JSON.parse(pendingBooking);
                    sessionStorage.removeItem('pending_booking');
                    
                    // Fill the form with stored data and submit
                    let form = document.getElementById('booking_form');
                    if(form) {
                        // Update form values
                        form.querySelector('input[name="check_in"]').value = booking.check_in;
                        form.querySelector('input[name="check_out"]').value = booking.check_out;
                        form.querySelector('select[name="adults"]').value = booking.adults;
                        form.querySelector('select[name="children"]').value = booking.children;
                        form.querySelector('input[name="total_amount"]').value = booking.total_amount;
                        
                        // Submit the form
                        form.submit();
                    }
                }
            <?php endif; ?>
        });
        
        // Star rating
        let stars = document.querySelectorAll('.star-rating i');
        let ratingInput = document.getElementById('rating_value');
        
        if(stars.length > 0) {
            stars.forEach(star => {
                star.addEventListener('mouseenter', function() {
                    let rating = this.dataset.rating;
                    stars.forEach((s, i) => {
                        if(i < rating) {
                            s.classList.remove('bi-star');
                            s.classList.add('bi-star-fill');
                        } else {
                            s.classList.remove('bi-star-fill');
                            s.classList.add('bi-star');
                        }
                    });
                });
                
                star.addEventListener('click', function() {
                    ratingInput.value = this.dataset.rating;
                });
            });
            
            document.querySelector('.star-rating').addEventListener('mouseleave', function() {
                let currentRating = ratingInput.value;
                stars.forEach((s, i) => {
                    if(i < currentRating) {
                        s.classList.remove('bi-star');
                        s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill');
                        s.classList.add('bi-star');
                    }
                });
            });
        }
        
        // Submit review
        document.getElementById('review_form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let ratingValue = document.getElementById('rating_value').value;
            if(ratingValue == 0) {
                alert('Please select a rating');
                return;
            }
            
            // Show loading state
            let submitBtn = this.querySelector('button[type="submit"]');
            let originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Submitting...';
            submitBtn.disabled = true;
            
            let formData = new FormData(this);
            formData.append('submit_review', '1');
            
            fetch('admin/ajax/submit_review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                console.log('Response:', data); // For debugging
                if(data == '1') {
                    alert('Review submitted successfully!');
                    location.reload();
                } else if(data == 'already_reviewed') {
                    alert('You have already reviewed this booking.');
                    location.reload();
                } else if(data == 'not_logged_in') {
                    alert('Please login to submit a review.');
                    var loginModal = new bootstrap.Modal(document.getElementById('LoginModal'));
                    loginModal.show();
                } else if(data == 'invalid_booking') {
                    alert('Invalid booking selected.');
                } else {
                    alert('Error submitting review. Please try again. (Error: ' + data + ')');
                }
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            })
            .catch(error => {
                alert('Network error occurred');
                console.error('Error:', error);
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Modify login form to handle redirect after login
        document.getElementById('loginForm')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let formData = new FormData(this);
            formData.append('login', '1');
            
            let alertDiv = document.getElementById('loginAlert');
            alertDiv.style.display = 'block';
            alertDiv.className = 'alert alert-info';
            alertDiv.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
            
            fetch('login_process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alertDiv.className = 'alert alert-success';
                    alertDiv.innerHTML = '<i class="bi bi-check-circle"></i> ' + data.message;
                    
                    // Check if there's a pending booking
                    let pendingBooking = sessionStorage.getItem('pending_booking');
                    if(pendingBooking) {
                        // Close modal and let the form submit
                        setTimeout(() => {
                            let modal = bootstrap.Modal.getInstance(document.getElementById('LoginModal'));
                            if(modal) {
                                modal.hide();
                            }
                            window.location.reload();
                        }, 1500);
                    } else {
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    }
                } else {
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + data.message;
                }
            })
            .catch(error => {
                alertDiv.className = 'alert alert-danger';
                alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Connection error. Please try again.';
            });
        });
        
        // Add event listeners for date changes on non-logged in form
        if(document.getElementById('login_check_in_display')) {
            document.getElementById('login_check_in_display').addEventListener('change', calculateTotalLogin);
            document.getElementById('login_check_out_display').addEventListener('change', calculateTotalLogin);
        }
    </script>
</body>
</html>