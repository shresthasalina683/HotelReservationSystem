<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
session_start();

if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    echo 'not_logged_in';
    exit;
}

if (isset($_POST['submit_review'])) {
    $user_id = $_SESSION['user_id'];
    $room_id = (int)$_POST['room_id'];
    $rating = (int)$_POST['rating'];
    $review = mysqli_real_escape_string($GLOBALS['con'], $_POST['review']);

    // Validate inputs
    if ($rating < 1 || $rating > 5) {
        echo 'invalid_rating';
        exit;
    }

    if (empty($review)) {
        echo 'empty_review';
        exit;
    }

    // Check if user has a completed booking for this room
    $booking_check_q = "SELECT id FROM booking_order 
                        WHERE user_id = ? AND room_id = ? 
                        AND booking_status = 'confirmed' 
                        ORDER BY id DESC LIMIT 1";
    $booking_check_values = [$user_id, $room_id];
    $booking_check_res = select_data($booking_check_q, $booking_check_values, 'ii');
    
    if (mysqli_num_rows($booking_check_res) == 0) {
        echo 'no_booking';
        exit;
    }
    
    $booking = mysqli_fetch_assoc($booking_check_res);
    $booking_id = $booking['id'];

    // Check if user already reviewed this booking
    $check_q = "SELECT id FROM rating_review WHERE user_id = ? AND room_id = ? AND booking_id = ?";
    $check_values = [$user_id, $room_id, $booking_id];
    $check_res = select_data($check_q, $check_values, 'iii');

    if (mysqli_num_rows($check_res) > 0) {
        echo 'already_reviewed';
        exit;
    }

    // Insert review with booking_id
    $insert_q = "INSERT INTO rating_review (user_id, room_id, booking_id, rating, review, created_at) 
                 VALUES (?, ?, ?, ?, ?, NOW())";
    $insert_values = [$user_id, $room_id, $booking_id, $rating, $review];
    $insert_res = insert_data($insert_q, $insert_values, 'iiiis');

    if ($insert_res > 0) {
        echo '1'; // Success
    } else {
        echo '0'; // Failed
    }
    exit;
}

echo 'invalid_request';
?>