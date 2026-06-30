<?php
session_start();
require_once('admin/inc/db_config.php');
require_once('inc/frontend.php');

// Check if user is logged in - FIXED: Redirect to homepage with message
if(!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    $_SESSION['error'] = "Please login to cancel booking.";
    header('Location: homepage.php');
    exit;
}

if(isset($_GET['id'])) {
    $booking_id = (int)$_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Check if booking belongs to user and is pending
    $check_q = "SELECT id FROM booking_order WHERE id = ? AND user_id = ? AND booking_status = 'pending'";
    $check_res = select_data($check_q, [$booking_id, $user_id], 'ii');
    
    if(mysqli_num_rows($check_res) > 0) {
        $q = "UPDATE booking_order SET booking_status = 'cancelled' WHERE id = ?";
        $res = update_data($q, [$booking_id], 'i');
        
        if($res > 0) {
            $_SESSION['success'] = "Booking cancelled successfully.";
        } else {
            $_SESSION['error'] = "Failed to cancel booking.";
        }
    } else {
        $_SESSION['error'] = "Invalid booking or cannot be cancelled.";
    }
}

header('Location: my_bookings.php');
exit;
?>