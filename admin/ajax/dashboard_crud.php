<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
require('../../inc/frontend.php'); // Added for currency function
adminLogin();

// Get dashboard stats
if(isset($_POST['get_stats'])) {
    // Total bookings
    $q = "SELECT COUNT(*) FROM booking_order";
    $total_bookings = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // New bookings (last 7 days) - using created_at
    $q = "SELECT COUNT(*) FROM booking_order WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $new_bookings = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // Active bookings (confirmed and not checked out yet)
    $q = "SELECT COUNT(*) FROM booking_order WHERE booking_status='confirmed' AND check_out >= CURDATE()";
    $active_bookings = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // Cancelled bookings
    $q = "SELECT COUNT(*) FROM booking_order WHERE booking_status='cancelled'";
    $cancelled_bookings = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // **CORRECT: Total revenue from confirmed AND paid bookings**
    $q = "SELECT SUM(total_price) FROM booking_order WHERE booking_status='confirmed' AND payment_status='1'";
    $total_revenue = mysqli_fetch_assoc(mysqli_query($con, $q))['SUM(total_price)'] ?? 0;
    
    // Total users
    $q = "SELECT COUNT(*) FROM user_cred";
    $total_users = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // New users (last 7 days) - using created_at
    $q = "SELECT COUNT(*) FROM user_cred WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
    $new_users = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // Total queries
    $q = "SELECT COUNT(*) FROM user_queries";
    $total_queries = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // Unseen queries
    $q = "SELECT COUNT(*) FROM user_queries WHERE seen=0";
    $unseen_queries = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // Total reviews
    $q = "SELECT COUNT(*) FROM rating_review";
    $total_reviews = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
    
    // Average rating
    $q = "SELECT AVG(rating) FROM rating_review";
    $avg_rating = round(mysqli_fetch_assoc(mysqli_query($con, $q))['AVG(rating)'] ?? 0, 1);
    
    $data = [
        'total_bookings' => $total_bookings,
        'new_bookings' => $new_bookings,
        'active_bookings' => $active_bookings,
        'cancelled_bookings' => $cancelled_bookings,
        'total_revenue' => $total_revenue,
        'total_users' => $total_users,
        'new_users' => $new_users,
        'total_queries' => $total_queries,
        'unseen_queries' => $unseen_queries,
        'total_reviews' => $total_reviews,
        'avg_rating' => $avg_rating
    ];
    
    echo json_encode($data);
}

// Get booking chart data
if(isset($_POST['get_chart_data'])) {
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $booking_data = [];
    $revenue_data = [];
    
    for($i = 1; $i <= 12; $i++) {
        // Bookings count per month (using created_at)
        $q = "SELECT COUNT(*) FROM booking_order WHERE MONTH(created_at)=$i AND YEAR(created_at)=YEAR(CURDATE())";
        $booking_count = mysqli_fetch_assoc(mysqli_query($con, $q))['COUNT(*)'];
        array_push($booking_data, $booking_count);
        
        // **CORRECT: Revenue per month from confirmed AND paid bookings**
        $q = "SELECT SUM(total_price) FROM booking_order 
              WHERE MONTH(created_at)=$i 
              AND YEAR(created_at)=YEAR(CURDATE()) 
              AND booking_status='confirmed' 
              AND payment_status='1'";
        $revenue = mysqli_fetch_assoc(mysqli_query($con, $q))['SUM(total_price)'] ?? 0;
        array_push($revenue_data, $revenue);
    }
    
    echo json_encode([
        'months' => $months,
        'booking_data' => $booking_data,
        'revenue_data' => $revenue_data
    ]);
}

// Get recent bookings (WITH CHECK-OUT DATE ADDED)
if(isset($_POST['get_recent_bookings'])) {
    $q = "SELECT bo.*, uc.name as user_name, r.name as room_name 
          FROM booking_order bo
          INNER JOIN user_cred uc ON bo.user_id = uc.id
          INNER JOIN rooms r ON bo.room_id = r.id
          ORDER BY bo.id DESC LIMIT 5";
    $res = mysqli_query($con, $q);
    
    $currency = getCurrencySymbol(); // Get currency symbol from frontend.php
    
    $data = "";
    while($row = mysqli_fetch_assoc($res)) {
        $status_badge = '';
        switch($row['booking_status']) {
            case 'pending':
                $status_badge = '<span class="badge bg-warning">Pending</span>';
                break;
            case 'confirmed':
                $status_badge = '<span class="badge bg-success">Confirmed</span>';
                break;
            case 'cancelled':
                $status_badge = '<span class="badge bg-danger">Cancelled</span>';
                break;
        }
        
        // Add payment status indicator
        $payment_status = ($row['payment_status'] == 1) 
            ? '<span class="badge bg-info">Paid</span>' 
            : '<span class="badge bg-secondary">Unpaid</span>';
        
        // Format dates
        $check_in = date('d M Y', strtotime($row['check_in']));
        $check_out = date('d M Y', strtotime($row['check_out']));
        
        // Calculate nights (optional)
        $nights = ceil((strtotime($row['check_out']) - strtotime($row['check_in'])) / (60*60*24));
        
        // Use currency symbol from function
        $data .= "
            <tr>
                <td>#{$row['order_id']}</td>
                <td>{$row['user_name']}</td>
                <td>{$row['room_name']}</td>
                <td>{$check_in}</td>
                <td><span class='fw-bold text-warning'>{$check_out}</span></td>
                <td>{$currency}{$row['total_price']}</td>
                <td>{$status_badge} {$payment_status}</td>
            </tr>
        ";
    }
    echo $data;
}
?>