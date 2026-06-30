<?php
session_start();
require_once('admin/inc/db_config.php');
require_once('inc/frontend.php');

// Check if site is in shutdown mode
$settings = getSettings();
if($settings && isset($settings['shutdown']) && $settings['shutdown'] == 1) {
    $_SESSION['error'] = "Booking is temporarily disabled due to maintenance";
    if(isset($_SERVER['HTTP_REFERER'])) {
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    } else {
        header('Location: rooms.php');
    }
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    $_SESSION['error'] = "Please login to book a room";
    header('Location: room_details.php?id=' . $_POST['room_id']);
    exit;
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $room_id = (int)$_POST['room_id'];
    $check_in = mysqli_real_escape_string($GLOBALS['con'], $_POST['check_in']);
    $check_out = mysqli_real_escape_string($GLOBALS['con'], $_POST['check_out']);
    $adults = (int)$_POST['adults'];
    $children = (int)$_POST['children'];
    $total_price = (float)$_POST['total_amount'];
    $user_id = $_SESSION['user_id'];
    
    // Validate dates
    if (strtotime($check_out) <= strtotime($check_in)) {
        $_SESSION['error'] = "Check-out date must be after check-in date";
        header('Location: room_details.php?id=' . $room_id);
        exit;
    }
    
    // Check room availability
    $check_q = "SELECT COUNT(*) as booked FROM booking_order 
                WHERE room_id = ? 
                AND booking_status IN ('pending', 'confirmed')
                AND (
                    (check_in BETWEEN ? AND ?)
                    OR (check_out BETWEEN ? AND ?)
                    OR (? BETWEEN check_in AND check_out)
                    OR (? BETWEEN check_in AND check_out)
                )";
    
    $check_values = [$room_id, $check_in, $check_out, $check_in, $check_out, $check_in, $check_out];
    $check_res = select_data($check_q, $check_values, 'issssss');
    
    if (!$check_res) {
        $_SESSION['error'] = "Database error occurred";
        header('Location: room_details.php?id=' . $room_id);
        exit;
    }
    
    $check_row = mysqli_fetch_assoc($check_res);
    
    if ($check_row['booked'] > 0) {
        $_SESSION['error'] = "Room is not available for selected dates";
        header('Location: room_details.php?id=' . $room_id);
        exit;
    }
    
    // Get room details for booking_details
    $room_q = "SELECT * FROM rooms WHERE id = ?";
    $room_res = select_data($room_q, [$room_id], 'i');
    $room = mysqli_fetch_assoc($room_res);
    
    // Get user details for booking_details
    $user_q = "SELECT * FROM user_cred WHERE id = ?";
    $user_res = select_data($user_q, [$user_id], 'i');
    $user = mysqli_fetch_assoc($user_res);
    
    // Generate order ID
    $order_id = 'ORD' . time() . rand(100, 999);
    
    // Start transaction
    mysqli_begin_transaction($GLOBALS['con']);
    
    try {
        // Insert into booking_order
        $booking_q = "INSERT INTO booking_order 
                      (user_id, room_id, check_in, check_out, adults, children, total_price, booking_status, order_id, created_at) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', ?, NOW())";
        
        $booking_values = [$user_id, $room_id, $check_in, $check_out, $adults, $children, $total_price, $order_id];
        $booking_res = insert_data($booking_q, $booking_values, 'iisssdis');
        
        if ($booking_res <= 0) {
            throw new Exception("Failed to insert booking order");
        }
        
        // Get the inserted booking ID
        $booking_id = mysqli_insert_id($GLOBALS['con']);
        
        // Calculate nights for room name display (optional)
        $nights = (strtotime($check_out) - strtotime($check_in)) / (60*60*24);
        
        // **NEW: Insert into booking_details**
        $details_q = "INSERT INTO booking_details 
                      (booking_id, room_name, price, total_paid, user_name, user_phone, user_email, address) 
                      VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $details_values = [
            $booking_id,
            $room['name'],           // Room name from rooms table
            $room['price'],          // Price per night
            $total_price,            // Total paid amount
            $user['name'],           // User name at time of booking
            $user['phone'] ?? '',    // User phone (with fallback)
            $user['email'],          // User email
            $user['address'] ?? ''   // User address (with fallback)
        ];
        
        $details_res = insert_data($details_q, $details_values, 'isssssss');
        
        if ($details_res <= 0) {
            throw new Exception("Failed to insert booking details");
        }
        
        // Commit transaction
        mysqli_commit($GLOBALS['con']);
        
        $_SESSION['success'] = "Booking successful! Your booking is pending confirmation.";
        header('Location: my_bookings.php');
        exit;
        
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($GLOBALS['con']);
        $_SESSION['error'] = "Booking failed: " . $e->getMessage();
        header('Location: room_details.php?id=' . $room_id);
        exit;
    }
    
} else {
    header('Location: rooms.php');
    exit;
}
?>