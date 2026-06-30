<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
require('../../inc/frontend.php');  
adminLogin();

// Define paths - NOW USING SINGLE FOLDER
define('ROOMS_FOLDER', '../../images/'); // Physical path for uploads
define('ROOMS_URL', '/website/images/'); // URL path for images

// Create folder if it doesn't exist
if (!file_exists(ROOMS_FOLDER)) {
    mkdir(ROOMS_FOLDER, 0777, true);
}

// Filter rooms for frontend
if(isset($_POST['filter_rooms'])) {
    
    // Sanitize and validate inputs
    $check_in = isset($_POST['check_in']) ? mysqli_real_escape_string($GLOBALS['con'], $_POST['check_in']) : '';
    $check_out = isset($_POST['check_out']) ? mysqli_real_escape_string($GLOBALS['con'], $_POST['check_out']) : '';
    
    // Validate numeric inputs
    $adults = isset($_POST['adults']) ? (int)$_POST['adults'] : 2;
    $children = isset($_POST['children']) ? (int)$_POST['children'] : 0;
    $min_price = isset($_POST['min_price']) ? (float)$_POST['min_price'] : 0;
    $max_price = isset($_POST['max_price']) ? (float)$_POST['max_price'] : 999999;
    $sort = isset($_POST['sort']) ? mysqli_real_escape_string($GLOBALS['con'], $_POST['sort']) : 'featured';
    
    // Ensure positive values
    $adults = max(1, $adults);
    $children = max(0, $children);
    $min_price = max(0, $min_price);
    $max_price = max($min_price, $max_price);
    
    $con = $GLOBALS['con'];
    
    // Display search criteria
    if(!empty($check_in) && !empty($check_out)) {
        $check_in_display = date('d M Y', strtotime($check_in));
        $check_out_display = date('d M Y', strtotime($check_out));
        echo "<div class='col-12 mb-4'>";
        echo "<div class='alert alert-info'>";
        echo "<i class='bi bi-calendar-check me-2'></i>";
        echo "<strong>$check_in_display to $check_out_display</strong> - ";
        echo "$adults Adults, $children Children";
        echo "</div></div>";
    }
    
    // Using prepared statement approach
    $params = array();
    $types = "";
    $conditions = array("status = 1");
    
    // Price filter
    $conditions[] = "price BETWEEN ? AND ?";
    $params[] = $min_price;
    $params[] = $max_price;
    $types .= "dd";
    
    // Guest capacity filter
    $conditions[] = "adult_limit >= ? AND child_limit >= ?";
    $params[] = $adults;
    $params[] = $children;
    $types .= "ii";
    
    // Availability filter if dates are provided
    if(!empty($check_in) && !empty($check_out)) {
        $conditions[] = "id NOT IN (
            SELECT room_id FROM booking_order 
            WHERE booking_status IN ('pending', 'confirmed')
            AND (
                (check_in BETWEEN ? AND ?)
                OR (check_out BETWEEN ? AND ?)
                OR (? BETWEEN check_in AND check_out)
                OR (? BETWEEN check_in AND check_out)
            )
        )";
        
        // Add parameters for the subquery (6 times for the 6 ? placeholders)
        for($i = 0; $i < 6; $i++) {
            if($i % 2 == 0) {
                $params[] = $check_in;
                $types .= "s";
            } else {
                $params[] = $check_out;
                $types .= "s";
            }
        }
    }
    
    // Build the WHERE clause
    $where_clause = implode(" AND ", $conditions);
    
    // Build the base query
    $q = "SELECT * FROM rooms WHERE $where_clause";
    
    // Add sorting
    if($sort == 'price_low') {
        $q .= " ORDER BY price ASC";
    } else if($sort == 'price_high') {
        $q .= " ORDER BY price DESC";
    } else if($sort == 'name') {
        $q .= " ORDER BY name ASC";
    } else {
        $q .= " ORDER BY featured DESC, id DESC";
    }
    
    // Execute with prepared statement
    $stmt = mysqli_prepare($con, $q);
    if($stmt) {
        if(!empty($params)) {
            // For PHP 5.6 compatibility, use call_user_func_array
            $bind_params = array($stmt, $types);
            foreach($params as $key => $value) {
                $bind_params[] = &$params[$key];
            }
            call_user_func_array('mysqli_stmt_bind_param', $bind_params);
        }
        
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        $total_rooms = mysqli_num_rows($res);
        echo "<div class='col-12 mb-3'><h5>Available Rooms ($total_rooms found)</h5></div>";
        
        if($total_rooms > 0) {
            while($room = mysqli_fetch_assoc($res)) {
                // Get the room thumbnail
                $thumb = getRoomThumb($room['id']);
                
                // CORRECT IMAGE PATH - Use the single images folder
                $image_path = "/website/images/" . $thumb;
                $default_image = "/website/images/default-room.jpg";
                
                // Check if file exists
                $full_path = "C:/xamppp/htdocs/website/images/" . $thumb;
                if(!file_exists($full_path) || $thumb == 'default-room.jpg') {
                    $image_path = $default_image;
                }
                
                // Shorten description
                $description = isset($room['description']) ? $room['description'] : '';
                $desc_short = substr($description, 0, 80);
                if(strlen($description) > 80) {
                    $desc_short .= '...';
                }
                ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card room-card border-0 shadow h-100">
                        <img src="<?php echo $image_path; ?>" 
                             class="card-img-top" 
                             style="height: 200px; object-fit: cover;"
                             alt="<?php echo htmlspecialchars($room['name']); ?>"
                             onerror="this.onerror=null; this.src='<?php echo $default_image; ?>';">
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($room['name']); ?></h5>
                            <h6 class="text-primary mb-2"><?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?>/night</h6>
                            <p class="card-text small text-muted mb-2">
                                <i class="bi bi-people"></i> Max <?php echo (int)$room['adult_limit']; ?> Adults, 
                                <?php echo (int)$room['child_limit']; ?> Children
                            </p>
                            <p class="card-text small"><?php echo htmlspecialchars($desc_short); ?></p>
                            <a href="/website/room_details.php?id=<?php echo (int)$room['id']; ?>" 
                               class="btn btn-sm btn-outline-dark w-100">View Details →</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo '<div class="col-12"><div class="alert alert-warning text-center py-4">
                  <i class="bi bi-exclamation-triangle fs-3 d-block mb-3"></i>
                  <h5>No rooms match your criteria</h5>
                  <p>Try different dates or guest count</p>
                  </div></div>';
        }
        
        mysqli_stmt_close($stmt);
    } else {
        echo '<div class="col-12"><div class="alert alert-danger text-center">
              <i class="bi bi-exclamation-triangle"></i> Database error occurred.
              </div></div>';
    }
    exit;
}

// Get all rooms for admin table
if(isset($_POST['get_rooms'])) {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM rooms ORDER BY id DESC";
    $res = mysqli_query($con, $q);
    
    if(mysqli_num_rows($res) > 0) {
        $i = 1;
        while($row = mysqli_fetch_assoc($res)) {
            // Get room thumbnail
            $thumb = getRoomThumb($row['id']);
            
            // FIXED: Using single images folder
            $image_url = '/website/images/' . $thumb;
            
            // Check if file exists on server
            $full_path = "C:/xamppp/htdocs/website/images/" . $thumb;
            $file_exists = file_exists($full_path) ? 'Yes' : 'No';
            $file_size = file_exists($full_path) ? round(filesize($full_path)/1024, 2) . ' KB' : 'N/A';
            
            $status = $row['status'] ? 'Active' : 'Inactive';
            $featured = $row['featured'] ? 'Yes' : 'No';
            $status_badge = $row['status'] ? 'bg-success' : 'bg-danger';
            $featured_badge = $row['featured'] ? 'bg-primary' : 'bg-secondary';
            
            echo <<<HTML
                <tr class="align-middle">
                    <td>{$i}</td>
                    <td>
                        <img src="{$image_url}" width="60px" height="60px" style="object-fit: cover; border-radius: 5px; border: 1px solid #ddd;" 
                             onerror="this.onerror=null; this.src='/website/images/default-room.jpg';">
                        <br>
                        <small style="font-size:10px;">File: {$thumb}</small>
                        <br>
                        <small style="font-size:10px;">Exists: {$file_exists}</small>
                        <br>
                        <small style="font-size:10px;">Size: {$file_size}</small>
                        <br>
                        <a href="room_images.php?id={$row['id']}" class="btn btn-sm btn-info mt-1">
                            <i class="bi bi-images"></i> Manage Images
                        </a>
                    </td>
                    <td>{$row['name']}</td>
                    <td>{$row['price']}</td>
                    <td>{$row['quantity']}</td>
                    <td><span class="badge {$featured_badge}">{$featured}</span></td>
                    <td><span class="badge {$status_badge}">{$status}</span></td>
                    <td>
                        <button type="button" onclick="edit_room({$row['id']})" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button type="button" onclick="toggle_featured({$row['id']}, {$row['featured']})" class="btn btn-warning btn-sm">
                            <i class="bi bi-star-fill"></i>
                        </button>
                        <button type="button" onclick="delete_room({$row['id']})" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            HTML;
            $i++;
        }
    } else {
        echo '<tr><td colspan="8" class="text-center">No rooms found</td></tr>';
    }
    exit;
}

// Get single room for editing
if(isset($_POST['get_room'])) {
    $id = (int)$_POST['get_room'];
    $q = "SELECT * FROM rooms WHERE id = ?";
    $values = [$id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        echo json_encode($row);
    }
    exit;
}

// Add room with images
if(isset($_POST['add_room'])) {
    $name = mysqli_real_escape_string($GLOBALS['con'], $_POST['name']);
    $price = (float)$_POST['price'];
    $adult_limit = (int)$_POST['adult_limit'];
    $child_limit = (int)$_POST['child_limit'];
    $quantity = (int)$_POST['quantity'];
    $area = (int)$_POST['area'];
    $description = mysqli_real_escape_string($GLOBALS['con'], $_POST['description']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    $q = "INSERT INTO rooms (name, price, adult_limit, child_limit, quantity, area, description, featured, status) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
    $values = [$name, $price, $adult_limit, $child_limit, $quantity, $area, $description, $featured];
    $res = insert_data($q, $values, 'sdiiiisi');
    
    if($res > 0) {
        $room_id = mysqli_insert_id($GLOBALS['con']);
        
        // FIXED: Using single images folder
        $img_folder = "C:/xamppp/htdocs/website/images/";
        
        // Create folder if it doesn't exist
        if(!file_exists($img_folder)) {
            mkdir($img_folder, 0777, true);
        }
        
        // Handle uploaded images
        if(isset($_FILES['uploaded_images']) && !empty($_FILES['uploaded_images']['name'][0])) {
            $is_first = true;
            foreach($_FILES['uploaded_images']['tmp_name'] as $key => $tmp_name) {
                if($_FILES['uploaded_images']['error'][$key] == 0) {
                    $img_name = $_FILES['uploaded_images']['name'][$key];
                    $ext = pathinfo($img_name, PATHINFO_EXTENSION);
                    $new_name = "room_" . $room_id . "_" . time() . "_" . $key . "." . $ext;
                    
                    if(move_uploaded_file($tmp_name, $img_folder . $new_name)) {
                        $thumb = $is_first ? 1 : 0;
                        $img_q = "INSERT INTO room_images (room_id, image, thumb) VALUES (?, ?, ?)";
                        $img_values = [$room_id, $new_name, $thumb];
                        insert_data($img_q, $img_values, 'isi');
                        $is_first = false;
                    }
                }
            }
        }
        
        echo "1"; // Success
    } else {
        echo "0"; // Failure
    }
    exit;
}

// Edit room
if(isset($_POST['edit_room'])) {
    $id = (int)$_POST['room_id'];
    $name = mysqli_real_escape_string($GLOBALS['con'], $_POST['name']);
    $price = (float)$_POST['price'];
    $adult_limit = (int)$_POST['adult_limit'];
    $child_limit = (int)$_POST['child_limit'];
    $quantity = (int)$_POST['quantity'];
    $area = (int)$_POST['area'];
    $description = mysqli_real_escape_string($GLOBALS['con'], $_POST['description']);
    $featured = isset($_POST['featured']) ? 1 : 0;
    
    $q = "UPDATE rooms SET name=?, price=?, adult_limit=?, child_limit=?, quantity=?, area=?, description=?, featured=? WHERE id=?";
    $values = [$name, $price, $adult_limit, $child_limit, $quantity, $area, $description, $featured, $id];
    $res = update_data($q, $values, 'sdiiiisii');
    
    echo $res > 0 ? "1" : "0";
    exit;
}

// Delete room
if(isset($_POST['delete_room'])) {
    $id = (int)$_POST['delete_room'];
    
    // First delete room images
    $img_q = "SELECT image FROM room_images WHERE room_id = ?";
    $img_values = [$id];
    $img_res = select_data($img_q, $img_values, 'i');
    
    while($row = mysqli_fetch_assoc($img_res)) {
        // FIXED: Using single images folder
        $img_path = "C:/xamppp/htdocs/website/images/" . $row['image'];
        if(file_exists($img_path)) {
            unlink($img_path);
        }
    }
    
    // Delete image records
    $del_img_q = "DELETE FROM room_images WHERE room_id = ?";
    delete_data($del_img_q, $img_values, 'i');
    
    // Delete room features and facilities
    $del_features_q = "DELETE FROM room_features WHERE room_id = ?";
    delete_data($del_features_q, $img_values, 'i');
    
    $del_facilities_q = "DELETE FROM room_facilities WHERE room_id = ?";
    delete_data($del_facilities_q, $img_values, 'i');
    
    // Finally delete the room
    $q = "DELETE FROM rooms WHERE id = ?";
    $res = delete_data($q, $img_values, 'i');
    
    echo $res > 0 ? "1" : "0";
    exit;
}

// Toggle featured status - FIXED VERSION
if(isset($_POST['toggle_featured'])) {
    // Get parameters
    $room_id = isset($_POST['toggle_featured']) ? (int)$_POST['toggle_featured'] : 0;
    $current = isset($_POST['current']) ? (int)$_POST['current'] : 0;
    
    // Validate
    if($room_id == 0) {
        echo "0 - Invalid room ID";
        exit;
    }
    
    // Calculate new status (toggle)
    $new_status = ($current == 1) ? 0 : 1;
    
    // Update database
    $q = "UPDATE rooms SET featured = ? WHERE id = ?";
    $values = [$new_status, $room_id];
    $res = update_data($q, $values, 'ii');
    
    if($res > 0) {
        echo "1";
    } else {
        // Check if room exists
        $check = select_data("SELECT id FROM rooms WHERE id = ?", [$room_id], 'i');
        if(mysqli_num_rows($check) == 0) {
            echo "0 - Room not found";
        } else {
            echo "0 - No changes made (maybe already set to that value?)";
        }
    }
    exit;
}
?>