<?php
session_start();
require_once('admin/inc/db_config.php');
require_once('inc/frontend.php');

// Check if user is logged in - FIXED: Show message instead of redirect
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Required - HYATT HOTEL</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <?php require('inc/links.php'); ?>
        <style>
            :root {
                --teal: #2c3e50;
            }
            body {
                background: #f8f9fa;
                font-family: 'Segoe UI', Arial, sans-serif;
            }
            .login-container {
                min-height: 80vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .login-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                padding: 50px;
                max-width: 500px;
                width: 90%;
                text-align: center;
            }
            .login-card i {
                font-size: 80px;
                color: var(--teal);
                margin-bottom: 20px;
            }
            .login-card h2 {
                color: #333;
                margin-bottom: 15px;
                font-weight: 600;
            }
            .login-card p {
                color: #666;
                margin-bottom: 30px;
                font-size: 16px;
            }
            .btn-login {
                background: var(--teal);
                color: white;
                padding: 12px 40px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s;
                margin: 10px;
            }
            .btn-login:hover {
                background: #1a252f;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(44,62,80,0.3);
            }
            .btn-home {
                background: #6c757d;
                color: white;
                padding: 12px 40px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s;
            }
            .btn-home:hover {
                background: #5a6268;
                color: white;
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        <?php require('inc/header.php'); ?>
        
        <div class="container">
            <div class="login-container">
                <div class="login-card">
                    <i class="bi bi-person-lock"></i>
                    <h2>Login Required</h2>
                    <p>Please login to view your booking history and manage your reservations.</p>
                    <div>
                        <button class="btn-login" data-bs-toggle="modal" data-bs-target="#LoginModal">
                            <i class="bi bi-box-arrow-in-right"></i> Login Now
                        </button>
                    </div>
                    <div class="mt-3">
                        <a href="homepage.php" class="btn-home">
                            <i class="bi bi-house"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <?php require('inc/footer.php'); ?>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
        // Auto-show login modal when page loads
        document.addEventListener('DOMContentLoaded', function() {
            var loginModal = new bootstrap.Modal(document.getElementById('LoginModal'));
            loginModal.show();
        });
        </script>
    </body>
    </html>
    <?php
    exit;
}

// User is logged in - continue with normal page
$user_id = $_SESSION['user_id'];

// Get success/error messages from session
$success_msg = isset($_SESSION['success']) ? $_SESSION['success'] : '';
$error_msg = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyatt Hotel - My Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<?php require('inc/links.php'); ?>
<style>
:root {
    --teal: #2c3e50;
}
.booking-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    transition: 0.3s;
    height: 100%;
    border-bottom: 4px solid transparent;
    margin-bottom: 20px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}
.booking-card:hover {
    transform: translateY(-5px);
    border-bottom-color: var(--teal);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.booking-card h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 22px;
    font-weight: 600;
}
.booking-card p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 8px;
}
.booking-card p i {
    width: 25px;
    color: var(--teal);
    font-size: 16px;
}
.status-badge {
    display: inline-block;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 500;
}
.status-pending {
    background: #fff3cd;
    color: #856404;
}
.status-confirmed {
    background: #d4edda;
    color: #155724;
}
.status-cancelled {
    background: #f8d7da;
    color: #721c24;
}
.btn-view {
    background: var(--teal);
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    display: inline-block;
    transition: 0.3s;
    border: none;
    width: 100%;
    text-align: center;
}
.btn-view:hover {
    background: #1a252f;
    color: white;
}
.btn-cancel {
    background: #dc3545;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    display: inline-block;
    transition: 0.3s;
    width: 100%;
    text-align: center;
    margin-top: 10px;
}
.btn-cancel:hover {
    background: #bb2d3b;
    color: white;
}
.empty-state {
    text-align: center;
    padding: 80px 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}
.empty-state i {
    font-size: 80px;
    color: #ccc;
    margin-bottom: 20px;
}
.empty-state h4 {
    color: #333;
    font-size: 28px;
    margin-bottom: 10px;
}
.empty-state p {
    color: #666;
    margin-bottom: 25px;
}
.btn-browse {
    background: var(--teal);
    color: white;
    padding: 12px 35px;
    border-radius: 5px;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
}
.btn-browse:hover {
    background: #1a252f;
    color: white;
}
.booking-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
}
.alert {
    border-radius: 10px;
    padding: 15px 20px;
    margin-bottom: 20px;
}
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
    text-align: center;
    margin-bottom: 40px;
}
.page-header h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 15px;
}
.page-header p {
    font-size: 18px;
    opacity: 0.9;
}
</style>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1 class="display-4 fw-bold">My Bookings</h1>
        <p class="lead">View and manage your hotel reservations</p>
    </div>
</div>

<div class="container mb-5">
    <?php if($success_msg): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle-fill me-2"></i> <?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if($error_msg): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <?php
        // Get user bookings
        $q = "SELECT bo.*, r.name as room_name, r.price, 
              (SELECT image FROM room_images WHERE room_id = r.id AND thumb = 1 LIMIT 1) as room_image
              FROM booking_order bo
              INNER JOIN rooms r ON bo.room_id = r.id
              WHERE bo.user_id = ?
              ORDER BY bo.id DESC";
        
        $values = [$user_id];
        $res = select_data($q, $values, 'i');
        
        if ($res && mysqli_num_rows($res) > 0) {
            while ($booking = mysqli_fetch_assoc($res)) {
                // Status class
                $status_class = '';
                $status_text = ucfirst($booking['booking_status'] ?? 'pending');
                
                switch(strtolower($status_text)) {
                    case 'pending':
                        $status_class = 'status-pending';
                        $status_text = 'Pending';
                        break;
                    case 'confirmed':
                        $status_class = 'status-confirmed';
                        $status_text = 'Confirmed';
                        break;
                    case 'cancelled':
                        $status_class = 'status-cancelled';
                        $status_text = 'Cancelled';
                        break;
                    default:
                        $status_class = 'status-pending';
                        $status_text = 'Pending';
                }
                
                // Format dates
                $check_in = date('d M Y', strtotime($booking['check_in']));
                $check_out = date('d M Y', strtotime($booking['check_out']));
                $nights = (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24);
                
                // Room image
                $room_image = '/website/images/default-room.jpg';
                if (!empty($booking['room_image'])) {
                    $image_path = '/website/images/' . $booking['room_image'];
                    $full_path = $_SERVER['DOCUMENT_ROOT'] . '/website/images/' . $booking['room_image'];
                    if (file_exists($full_path)) {
                        $room_image = $image_path;
                    }
                }
                
                // Use order_id if exists, otherwise use id
                $display_id = !empty($booking['order_id']) ? $booking['order_id'] : '#' . str_pad($booking['id'], 5, '0', STR_PAD_LEFT);
                
                // Use total_price
                $total_amount = $booking['total_price'] ?? ($booking['price'] * $nights);
                ?>
                <div class="col-lg-6 mb-4">
                    <div class="booking-card">
                        <img src="<?php echo $room_image; ?>" class="booking-img" alt="<?php echo $booking['room_name']; ?>">
                        <h4><?php echo $booking['room_name']; ?></h4>
                        
                        <p><i class="bi bi-calendar"></i> <?php echo $check_in; ?> – <?php echo $check_out; ?></p>
                        <p><i class="bi bi-moon"></i> <?php echo $nights; ?> night<?php echo $nights > 1 ? 's' : ''; ?></p>
                        <p><i class="bi bi-person"></i> <?php echo $booking['adults'] ?? 2; ?> Adults 
                        <?php if(($booking['children'] ?? 0) > 0): ?>
                            , <?php echo $booking['children']; ?> Children
                        <?php endif; ?>
                        </p>
                        <p><i class="bi bi-hash"></i> Order ID: <?php echo $display_id; ?></p>
                        
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-bold fs-5" style="color: var(--teal);"><?php echo getCurrencySymbol(); ?><?php echo number_format($total_amount); ?></span>
                            <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <a href="booking_details.php?id=<?php echo $booking['id']; ?>" class="btn-view">
                                <i class="bi bi-eye"></i> View Details
                            </a>
                            <?php if(strtolower($booking['booking_status']) == 'pending'): ?>
                                <a href="cancel_booking.php?id=<?php echo $booking['id']; ?>" class="btn-cancel" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    <i class="bi bi-x-circle"></i> Cancel
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-calendar-x"></i>
                    <h4>No Bookings Found</h4>
                    <p>You haven't made any bookings yet. Ready to experience luxury?</p>
                    <a href="rooms.php" class="btn-browse">Browse Rooms</a>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>

<?php require('inc/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>