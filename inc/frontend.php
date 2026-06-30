<?php
// frontend.php - All frontend functions for the hotel website

require(__DIR__ . '/../admin/inc/db_config.php');
// Get all active features - THIS SHOULD ONLY APPEAR ONCE
function getFeatures() {
    $res = selectAll('features');
    return $res;
}

// Get all active facilities
function getFacilities() {
    $res = selectAll('facilities');
    return $res;
}

// Get all active rooms with optional limit
function getRooms($limit = null) {
    $con = $GLOBALS['con'];
    $limit_clause = $limit ? "LIMIT $limit" : "";
    $q = "SELECT * FROM rooms WHERE status=1 ORDER BY featured DESC $limit_clause";
    $res = mysqli_query($con, $q);
    return $res;
}

// Get room features
function getRoomFeatures($room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT f.* FROM features f
          INNER JOIN room_features rf ON f.id = rf.features_id
          WHERE rf.room_id = ?";
    $values = [$room_id];
    return select_data($q, $values, 'i');
}

// Get room facilities
function getRoomFacilities($room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT f.* FROM facilities f
          INNER JOIN room_facilities rf ON f.id = rf.facilities_id
          WHERE rf.room_id = ?";
    $values = [$room_id];
    return select_data($q, $values, 'i');
}

// Get room images
function getRoomImages($room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM room_images WHERE room_id = ?";
    $values = [$room_id];
    return select_data($q, $values, 'i');
}

// Get room thumbnail image
function getRoomThumb($room_id) {
    $con = $GLOBALS['con'];
    
    // Try to get thumbnail first
    $q = "SELECT image FROM room_images WHERE room_id = ? AND thumb = 1 LIMIT 1";
    
    if($stmt = mysqli_prepare($con, $q)) {
        mysqli_stmt_bind_param($stmt, 'i', $room_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);
            return $row['image'];
        }
        mysqli_stmt_close($stmt);
    }
    
    // If no thumbnail, get any image
    $q = "SELECT image FROM room_images WHERE room_id = ? LIMIT 1";
    
    if($stmt = mysqli_prepare($con, $q)) {
        mysqli_stmt_bind_param($stmt, 'i', $room_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        if(mysqli_num_rows($res) > 0) {
            $row = mysqli_fetch_assoc($res);
            mysqli_stmt_close($stmt);
            return $row['image'];
        }
        mysqli_stmt_close($stmt);
    }
    
    return 'default-room.jpg';
}

// Get general settings
function getSettings() {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM settings WHERE sr_no=1";
    $res = mysqli_query($con, $q);
    return mysqli_fetch_assoc($res);
}

// Get contact details
function getContacts() {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM contact_details WHERE sr_no=1";
    $res = mysqli_query($con, $q);
    return mysqli_fetch_assoc($res);
}

// Get carousel items
function getCarousel() {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM carousel WHERE status=1 ORDER BY id DESC";
    $res = mysqli_query($con, $q);
    return $res;
}

// Get featured rooms (for homepage) - FIXED VERSION
function getFeaturedRooms($limit = 3) {
    $con = $GLOBALS['con'];
    
    // Make sure we're using the correct column names
    $q = "SELECT * FROM rooms WHERE status = 1 AND featured = 1 ORDER BY id DESC LIMIT $limit";
    $res = mysqli_query($con, $q);
    
    // Return the result (even if empty)
    return $res;
}

// Check room availability
function checkRoomAvailability($check_in, $check_out, $adults, $children) {
    $con = $GLOBALS['con'];
    
    $check_in = date('Y-m-d', strtotime($check_in));
    $check_out = date('Y-m-d', strtotime($check_out));
    
    $q = "SELECT r.*, 
          COALESCE((
              SELECT SUM(bo.quantity_booked) FROM booking_order bo 
              WHERE bo.room_id = r.id 
              AND bo.booking_status IN ('pending', 'confirmed')
              AND (
                  (bo.check_in <= ? AND bo.check_out > ?) OR
                  (bo.check_in < ? AND bo.check_out >= ?) OR
                  (bo.check_in >= ? AND bo.check_out <= ?)
              )
          ), 0) as total_booked
          FROM rooms r
          WHERE r.status = 1
          AND r.adult_limit >= ?
          AND r.child_limit >= ?
          HAVING total_booked < r.quantity
          ORDER BY r.featured DESC, r.price ASC";
    
    $values = [$check_out, $check_in, $check_out, $check_in, $check_in, $check_out, $adults, $children];
    $res = select_data($q, $values, 'ssssssii');
    return $res;
}

// Get all team members
function getTeam() {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM team_details ORDER BY sr_no DESC";
    $res = mysqli_query($con, $q);
    return $res;
}

// Get room by ID
function getRoomById($room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT * FROM rooms WHERE id = ? AND status = 1";
    $values = [$room_id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res);
    }
    return null;
}

// Get all reviews/ratings for a room
function getRoomReviews($room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT r.*, u.name as user_name FROM rating_review r
          INNER JOIN user_cred u ON r.user_id = u.id
          WHERE r.room_id = ? AND r.status = 1
          ORDER BY r.datetime DESC";
    $values = [$room_id];
    return select_data($q, $values, 'i');
}

// Get average rating for a room
function getRoomAverageRating($room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT AVG(rating) as avg_rating, COUNT(*) as total_reviews 
          FROM rating_review 
          WHERE room_id = ? AND status = 1";
    $values = [$room_id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res);
    }
    return ['avg_rating' => 0, 'total_reviews' => 0];
}

// Check if user has already reviewed a room
function hasUserReviewed($user_id, $room_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT id FROM rating_review WHERE user_id = ? AND room_id = ?";
    $values = [$user_id, $room_id];
    $res = select_data($q, $values, 'ii');
    
    return mysqli_num_rows($res) > 0;
}

// Get all bookings for a user
function getUserBookings($user_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT bo.*, r.name as room_name, r.price, 
          (SELECT image FROM room_images WHERE room_id = r.id AND thumb = 1 LIMIT 1) as room_image
          FROM booking_order bo
          INNER JOIN rooms r ON bo.room_id = r.id
          WHERE bo.user_id = ?
          ORDER BY bo.id DESC";
    $values = [$user_id];
    return select_data($q, $values, 'i');
}

// Get booking details by ID
function getBookingById($booking_id) {
    $con = $GLOBALS['con'];
    $q = "SELECT bo.*, r.name as room_name, r.price, r.adult_limit, r.child_limit,
          (SELECT image FROM room_images WHERE room_id = r.id AND thumb = 1 LIMIT 1) as room_image
          FROM booking_order bo
          INNER JOIN rooms r ON bo.room_id = r.id
          WHERE bo.id = ?";
    $values = [$booking_id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        return mysqli_fetch_assoc($res);
    }
    return null;
}

// Calculate total nights between two dates
function getNights($check_in, $check_out) {
    $datetime1 = new DateTime($check_in);
    $datetime2 = new DateTime($check_out);
    $interval = $datetime1->diff($datetime2);
    return $interval->days;
}

// Calculate total price for booking
function calculateTotalPrice($room_price, $check_in, $check_out, $quantity = 1) {
    $nights = getNights($check_in, $check_out);
    return $room_price * $nights * $quantity;
}

// Format date for display
function formatDate($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

// Get currency symbol - CHANGED TO NEPALI RUPEES
function getCurrencySymbol() {
    return 'Rs.'; 
}

// Format price with currency
function formatPrice($price) {
    return getCurrencySymbol() . ' ' . number_format($price);
}
?>