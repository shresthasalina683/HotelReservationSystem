<?php
session_start();
require_once('admin/inc/db_config.php');
require_once('inc/frontend.php');

// Check if user is logged in
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Required - HYATT HOTEL</title>
        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <style>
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
                padding: 40px;
                max-width: 400px;
                width: 100%;
                text-align: center;
            }
            .login-card i {
                font-size: 80px;
                color: #2c3e50;
                margin-bottom: 20px;
            }
            .login-card h2 {
                color: #2c3e50;
                margin-bottom: 15px;
            }
            .login-card p {
                color: #666;
                margin-bottom: 30px;
            }
            .btn-login {
                background: #2c3e50;
                color: white;
                padding: 12px 40px;
                border: none;
                border-radius: 5px;
                font-size: 18px;
                cursor: pointer;
                transition: background 0.3s;
            }
            .btn-login:hover {
                background: #1a252f;
            }
            .btn-home {
                background: #6c757d;
                color: white;
                padding: 12px 40px;
                border: none;
                border-radius: 5px;
                font-size: 18px;
                text-decoration: none;
                display: inline-block;
                margin-top: 10px;
            }
            .btn-home:hover {
                background: #5a6268;
                color: white;
            }
        </style>
    </head>
    <body>
        <!-- Simple Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="homepage.php">HYATT HOTEL</a>
            </div>
        </nav>

        <div class="container">
            <div class="login-container">
                <div class="login-card">
                    <i class="bi bi-person-lock"></i>
                    <h2>Login Required</h2>
                    <p>You need to be logged in to view booking details.</p>
                    
                    <!-- Simple Login Form -->
                    <form id="simpleLoginForm">
                        <div class="mb-3 text-start">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div id="loginMessage" class="alert d-none"></div>
                        <button type="submit" class="btn-login w-100">Login</button>
                    </form>
                    
                    <div class="mt-3">
                        <a href="homepage.php" class="btn-home">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        
        <script>
        document.getElementById('simpleLoginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            let formData = new FormData(this);
            formData.append('login', '1');
            
            let messageDiv = document.getElementById('loginMessage');
            messageDiv.className = 'alert alert-info';
            messageDiv.classList.remove('d-none');
            messageDiv.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
            
            fetch('login_process.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    messageDiv.className = 'alert alert-success';
                    messageDiv.innerHTML = '<i class="bi bi-check-circle"></i> ' + data.message;
                    
                    // Redirect to the booking page after successful login
                    setTimeout(() => {
                        window.location.href = 'booking_details.php?id=<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>';
                    }, 1500);
                } else {
                    messageDiv.className = 'alert alert-danger';
                    messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + data.message;
                }
            })
            .catch(error => {
                messageDiv.className = 'alert alert-danger';
                messageDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Connection error. Please try again.';
            });
        });
        </script>
    </body>
    </html>
    <?php
    exit;
}

// Original code for logged-in users continues here...
$booking_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_id = $_SESSION['user_id'];

// Get booking details - REMOVED room_image from query
$q = "SELECT bo.*, r.name as room_name, r.price, r.description, r.adult_limit, r.child_limit
      FROM booking_order bo
      INNER JOIN rooms r ON bo.room_id = r.id
      WHERE bo.id = ? AND bo.user_id = ?";
$values = [$booking_id, $user_id];
$res = select_data($q, $values, 'ii');

if (mysqli_num_rows($res) == 0) {
    header('Location: my_bookings.php');
    exit;
}

$booking = mysqli_fetch_assoc($res);

// Calculate nights
$nights = (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60 * 60 * 24);

// Status badge color
$status_color = 'warning';
if ($booking['booking_status'] == 'confirmed') $status_color = 'success';
if ($booking['booking_status'] == 'cancelled') $status_color = 'danger';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details - HYATT HOTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Header/Navbar styling - FIXED for visibility */
        .navbar {
            background: #2c3e50 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar .navbar-brand,
        .navbar .nav-link,
        .navbar .dropdown-toggle,
        .navbar .btn-outline-dark {
            color: white !important;
        }
        
        .navbar .btn-outline-dark {
            border-color: white !important;
        }
        
        .navbar .btn-outline-dark:hover {
            background: white !important;
            color: #2c3e50 !important;
        }
        
        .navbar .dropdown-menu {
            background: white !important;
        }
        
        .navbar .dropdown-item {
            color: #333 !important;
        }
        
        .navbar .dropdown-item:hover {
            background: #f8f9fa !important;
            color: #2c3e50 !important;
        }
        
        .navbar .dropdown-toggle {
            color: white !important;
        }
        
        .navbar .dropdown-toggle img {
            border: 2px solid white;
        }
        
        .text-white {
            color: white !important;
        }
        
        .bg-dark {
            background-color: #2c3e50 !important;
        }
        
        .container.my-5 {
            flex: 1;
        }
        
        .details-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .details-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
        }
        
        .details-body {
            padding: 30px;
        }
        
        .info-row {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #555;
        }
        
        .info-value {
            color: #333;
        }
        
        .btn-back {
            background: #2c3e50;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
        }
        
        .btn-back:hover {
            background: #1a252f;
            color: white;
        }
        
        /* Footer Styling - Match your footer.php */
        footer {
            margin-top: auto;
        }
        
        .bg-dark-blue {
            background-color: #2c3e50 !important;
        }
        
        footer a:hover {
            color: white !important;
            text-decoration: underline !important;
        }
        
        .text-white-50 {
            color: rgba(255, 255, 255, 0.7) !important;
        }
        
        .btn-outline-light:hover {
            background-color: white !important;
            color: #2c3e50 !important;
        }
    </style>
</head>
<body>
    <?php require('inc/header.php'); ?>
    
    <div class="container my-5">
        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="details-card">
                    <div class="details-header text-center">
                        <h2 class="mb-2">Booking Details</h2>
                        <p class="mb-0">Order ID: <?php echo $booking['order_id']; ?></p>
                    </div>
                    
                    <div class="details-body">
                        <!-- Room Info - First Row -->
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Room Name</div>
                                    <div class="info-value h4"><?php echo $booking['room_name']; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Booking Status</div>
                                    <div class="info-value">
                                        <span class="badge bg-<?php echo $status_color; ?> fs-6 p-2">
                                            <?php echo ucfirst($booking['booking_status']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Dates -->
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Check-in Date</div>
                                    <div class="info-value"><?php echo date('d M Y', strtotime($booking['check_in'])); ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Check-out Date</div>
                                    <div class="info-value"><?php echo date('d M Y', strtotime($booking['check_out'])); ?></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Guests -->
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Number of Nights</div>
                                    <div class="info-value"><?php echo $nights; ?> night<?php echo $nights > 1 ? 's' : ''; ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Guests</div>
                                    <div class="info-value">
                                        <?php echo $booking['adults']; ?> Adults, 
                                        <?php echo $booking['children']; ?> Children
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Price - FIXED: Using total_price instead of total_amount -->
                        <div class="info-row">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-label">Price per Night</div>
                                    <div class="info-value"><?php echo getCurrencySymbol(); ?><?php echo number_format($booking['price']); ?></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-label">Total Amount</div>
                                    <div class="info-value h4 text-primary">
                                        <?php 
                                        // Fix: Use total_price (database column name)
                                        $total_amount = isset($booking['total_price']) ? $booking['total_price'] : 0;
                                        echo getCurrencySymbol(); ?><?php echo number_format($total_amount); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Booking Date -->
                        <div class="info-row">
                            <div class="info-label">Booking Date</div>
                            <div class="info-value"><?php echo date('d M Y, h:i A', strtotime($booking['created_at'])); ?></div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="text-center mt-4">
                            <?php if($booking['booking_status'] == 'pending'): ?>
                                <a href="cancel_booking.php?id=<?php echo $booking['id']; ?>" class="btn btn-danger me-2" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                    <i class="bi bi-x-circle"></i> Cancel Booking
                                </a>
                            <?php endif; ?>
                            <a href="my_bookings.php" class="btn-back">
                                <i class="bi bi-arrow-left"></i> Back to My Bookings
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require('inc/footer.php'); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>