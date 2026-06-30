<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Confirm booking
if(isset($_POST['confirm_booking'])) {
    $booking_id = (int)$_POST['confirm_booking'];
    
    $q = "UPDATE booking_order SET booking_status = 'confirmed' WHERE id = ?";
    $values = [$booking_id];
    $res = update_data($q, $values, 'i');
    
    echo $res > 0 ? '1' : '0';
    exit;
}

// Cancel booking
if(isset($_POST['cancel_booking'])) {
    $booking_id = (int)$_POST['cancel_booking'];
    
    $q = "UPDATE booking_order SET booking_status = 'cancelled' WHERE id = ?";
    $values = [$booking_id];
    $res = update_data($q, $values, 'i');
    
    echo $res > 0 ? '1' : '0';
    exit;
}

// **FIXED: Mark booking as paid - ONLY AFTER CHECK-OUT DATE**
if(isset($_POST['mark_as_paid'])) {
    $booking_id = (int)$_POST['mark_as_paid'];
    
    // First check if booking exists and get check-out date
    $check_q = "SELECT * FROM booking_order WHERE id = ?";
    $check_res = select_data($check_q, [$booking_id], 'i');
    
    if(mysqli_num_rows($check_res) > 0) {
        $booking = mysqli_fetch_assoc($check_res);
        $today = date('Y-m-d');
        $check_out = $booking['check_out'];
        
        // Only allow marking as paid if:
        // 1. Booking is confirmed
        // 2. Check-out date is today or in the past (guest has stayed)
        // 3. Not already paid
        if($booking['booking_status'] != 'confirmed') {
            echo 'not_confirmed';
            exit;
        }
        
        if($booking['payment_status'] == 1) {
            echo 'already_paid';
            exit;
        }
        
        if(strtotime($check_out) > strtotime($today)) {
            echo 'cannot_paid_before_checkout';
            exit;
        }
        
        // All conditions met - mark as paid
        $q = "UPDATE booking_order SET payment_status = '1' WHERE id = ?";
        $values = [$booking_id];
        $res = update_data($q, $values, 'i');
        
        echo $res > 0 ? '1' : '0';
    } else {
        echo 'invalid_booking';
    }
    exit;
}

// **NEW: Mark booking as unpaid (if needed)**
if(isset($_POST['mark_as_unpaid'])) {
    $booking_id = (int)$_POST['mark_as_unpaid'];
    
    $q = "UPDATE booking_order SET payment_status = '0' WHERE id = ?";
    $values = [$booking_id];
    $res = update_data($q, $values, 'i');
    
    echo $res > 0 ? '1' : '0';
    exit;
}

// Get booking details
if(isset($_POST['get_booking'])) {
    $booking_id = (int)$_POST['get_booking'];
    
    $q = "SELECT bo.*, r.name as room_name, u.name as user_name, u.email as user_email, u.phone as user_phone
          FROM booking_order bo
          INNER JOIN rooms r ON bo.room_id = r.id
          INNER JOIN user_cred u ON bo.user_id = u.id
          WHERE bo.id = ?";
    $values = [$booking_id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Booking not found']);
    }
    exit;
}

// Get all bookings (for dashboard)
if(isset($_POST['get_bookings'])) {
    $q = "SELECT bo.*, r.name as room_name, u.name as user_name 
          FROM booking_order bo
          INNER JOIN rooms r ON bo.room_id = r.id
          INNER JOIN user_cred u ON bo.user_id = u.id
          ORDER BY bo.id DESC";
    $res = mysqli_query($con, $q);
    
    $data = [];
    while($row = mysqli_fetch_assoc($res)) {
        $data[] = $row;
    }
    
    echo json_encode($data);
    exit;
}
?>