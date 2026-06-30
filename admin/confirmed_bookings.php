<?php
require('inc/essentials.php');
require('inc/db_config.php');
require('../inc/frontend.php'); // For currency function
adminLogin();

// Get all confirmed bookings (not just pending)
$q = "SELECT bo.*, r.name as room_name, u.name as user_name, u.email as user_email, u.phone as user_phone
      FROM booking_order bo
      INNER JOIN rooms r ON bo.room_id = r.id
      INNER JOIN user_cred u ON bo.user_id = u.id
      WHERE bo.booking_status = 'confirmed'
      ORDER BY bo.check_out DESC, bo.id DESC";
$res = mysqli_query($con, $q);

// Get current date for comparison
$today = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Confirmed Bookings</title>
    <?php require('inc/links.php'); ?>
    <style>
        :root {
            --teal: #2c3e50;
        }
        .booking-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            border-left: 4px solid #28a745;
            transition: 0.3s;
        }
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .booking-card h5 {
            color: #333;
            margin-bottom: 15px;
            font-weight: 600;
        }
        .booking-info {
            margin-bottom: 12px;
            line-height: 1.5;
        }
        .booking-info i {
            width: 25px;
            color: var(--teal);
            font-size: 16px;
        }
        .booking-info strong {
            color: #555;
            margin-right: 5px;
        }
        .email-field {
            word-break: break-all;
            background: #f8f9fa;
            padding: 5px 8px;
            border-radius: 4px;
            margin-top: 3px;
            font-size: 0.9em;
        }
        .status-badge {
            background: #28a745;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .payment-badge {
            background: #6c757d;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-left: 10px;
        }
        .payment-badge.paid {
            background: #28a745;
        }
        .stay-badge {
            background: #17a2b8;
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            margin-left: 10px;
        }
        .btn-action {
            padding: 8px 20px;
            margin-right: 10px;
            border: none;
            border-radius: 5px;
            font-weight: 500;
            transition: 0.3s;
        }
        .btn-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 10px rgba(0,0,0,0.2);
        }
        .btn-mark-paid {
            background: #17a2b8;
            color: white;
        }
        .btn-mark-paid:disabled {
            background: #6c757d;
            cursor: not-allowed;
            opacity: 0.6;
        }
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 250px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        .booking-date {
            background: #f8f9fa;
            padding: 8px 12px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 0.9em;
        }
        .total-amount {
            font-size: 1.2em;
            font-weight: bold;
            color: #28a745;
        }
        hr {
            margin: 15px 0;
            border-top: 1px solid #e0e0e0;
        }
        .payment-info {
            background: #f0f8ff;
            padding: 10px;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 0.9em;
        }
        .filter-section {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    <?php require('inc/header.php'); ?>
    
    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4">
                <h3 class="mb-4"><i class="bi bi-check-circle-fill text-success me-2"></i>CONFIRMED BOOKINGS</h3>
                
                <!-- Filter Section -->
                <div class="filter-section">
                    <div class="row align-items-center">
                        <div class="col-md-4">
                            <h6 class="mb-0"><i class="bi bi-funnel"></i> Filter by:</h6>
                        </div>
                        <div class="col-md-8">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-primary active" onclick="filterBookings('all')" id="filter-all">All</button>
                                <button type="button" class="btn btn-outline-primary" onclick="filterBookings('unpaid')" id="filter-unpaid">Unpaid</button>
                                <button type="button" class="btn btn-outline-primary" onclick="filterBookings('paid')" id="filter-paid">Paid</button>
                                <button type="button" class="btn btn-outline-primary" onclick="filterBookings('ready')" id="filter-ready">Ready for Payment</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <?php if(mysqli_num_rows($res) > 0): ?>
                    <div class="row" id="bookings-container">
                        <?php while($booking = mysqli_fetch_assoc($res)): 
                            // Use total_price
                            $total = $booking['total_price'] ?? 0;
                            
                            // Format dates
                            $check_in = date('d-m-Y', strtotime($booking['check_in']));
                            $check_out = date('d-m-Y', strtotime($booking['check_out']));
                            $check_out_timestamp = strtotime($booking['check_out']);
                            $today_timestamp = strtotime($today);
                            $nights = (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / (60*60*24);
                            
                            // Format booking date
                            $booking_date = isset($booking['created_at']) ? date('d-m-Y H:i', strtotime($booking['created_at'])) : 'N/A';
                            
                            // Payment status
                            $payment_status = $booking['payment_status'] ?? 0;
                            $payment_badge = $payment_status == 1 ? 
                                '<span class="payment-badge paid"><i class="bi bi-check-circle"></i> Paid</span>' : 
                                '<span class="payment-badge"><i class="bi bi-clock"></i> Unpaid</span>';
                            
                            // Check if stay is completed (check-out date passed)
                            $is_stay_completed = $check_out_timestamp <= $today_timestamp;
                            
                            // Determine if Mark Paid button should be shown
                            $show_mark_paid = ($payment_status == 0 && $is_stay_completed);
                            $mark_paid_title = $show_mark_paid ? 'Mark as paid (guest has completed stay)' : 'Payment only available after check-out date';
                            
                            // Add data attributes for filtering
                            $data_status = $payment_status == 1 ? 'paid' : 'unpaid';
                            $data_ready = ($payment_status == 0 && $is_stay_completed) ? 'ready' : 'not-ready';
                        ?>
                        <div class="col-md-6 mb-4 booking-item" data-status="<?php echo $data_status; ?>" data-ready="<?php echo $data_ready; ?>">
                            <div class="booking-card">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="mb-0">
                                        <i class="bi bi-ticket-perforated me-2"></i>
                                        Booking #<?php echo $booking['id']; ?>
                                        <?php echo $payment_badge; ?>
                                    </h5>
                                    <span class="status-badge">
                                        <i class="bi bi-check-circle"></i> Confirmed
                                    </span>
                                </div>
                                
                                <!-- First Row - Guest and Room Info -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="booking-info">
                                            <i class="bi bi-person-circle"></i> 
                                            <strong>Guest:</strong> <?php echo $booking['user_name']; ?>
                                        </div>
                                        <div class="booking-info">
                                            <i class="bi bi-envelope"></i> 
                                            <strong>Email:</strong>
                                            <div class="email-field">
                                                <?php echo $booking['user_email']; ?>
                                            </div>
                                        </div>
                                        <div class="booking-info">
                                            <i class="bi bi-phone"></i> 
                                            <strong>Phone:</strong> <?php echo $booking['user_phone'] ?? 'N/A'; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="booking-info">
                                            <i class="bi bi-door-open"></i> 
                                            <strong>Room:</strong> <?php echo $booking['room_name']; ?>
                                        </div>
                                        <div class="booking-info">
                                            <i class="bi bi-people"></i> 
                                            <strong>Guests:</strong> <?php echo $booking['adults']; ?> Adults, <?php echo $booking['children']; ?> Children
                                        </div>
                                        <div class="booking-info">
                                            <i class="bi bi-moon"></i> 
                                            <strong>Nights:</strong> <?php echo $nights; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Second Row - Dates with Stay Status -->
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <div class="booking-info">
                                            <i class="bi bi-calendar-check"></i> 
                                            <strong>Check-in:</strong> <?php echo $check_in; ?>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="booking-info">
                                            <i class="bi bi-calendar-x"></i> 
                                            <strong>Check-out:</strong> <?php echo $check_out; ?>
                                            <?php if($is_stay_completed): ?>
                                                <span class="stay-badge"><i class="bi bi-check-circle"></i> Stay Completed</span>
                                            <?php else: ?>
                                                <span class="payment-badge"><i class="bi bi-clock"></i> Stay in Progress</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Third Row - Payment Info -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <div class="booking-info">
                                            <i class="bi bi-cash-stack"></i> 
                                            <strong>Total:</strong> 
                                            <span class="total-amount"><?php echo getCurrencySymbol(); ?><?php echo number_format($total); ?></span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="booking-info">
                                            <i class="bi bi-hash"></i> 
                                            <strong>Order ID:</strong> 
                                            <span class="text-primary"><?php echo $booking['order_id'] ?? 'N/A'; ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Payment Info Message -->
                                <?php if(!$is_stay_completed && $payment_status == 0): ?>
                                <div class="payment-info">
                                    <i class="bi bi-info-circle text-info"></i>
                                    <small>Payment can only be marked after check-out date (<?php echo $check_out; ?>). Guest must complete stay first.</small>
                                </div>
                                <?php endif; ?>
                                
                                <?php if($is_stay_completed && $payment_status == 0): ?>
                                <div class="payment-info" style="background: #d4edda;">
                                    <i class="bi bi-check-circle text-success"></i>
                                    <small class="text-success fw-bold">Stay completed! Ready to mark as paid.</small>
                                </div>
                                <?php endif; ?>
                                
                                <!-- Booking Date - Separated Line -->
                                <div class="booking-date">
                                    <i class="bi bi-clock-history me-2"></i>
                                    <strong>Booked on:</strong> <?php echo $booking_date; ?>
                                </div>
                                
                                <hr>
                                
                                <!-- Action Buttons -->
                                <div class="text-end">
                                    <?php if($payment_status == 0): ?>
                                        <button class="btn-action btn-mark-paid" 
                                                onclick="mark_as_paid(<?php echo $booking['id']; ?>)"
                                                <?php echo !$show_mark_paid ? 'disabled' : ''; ?>
                                                title="<?php echo $mark_paid_title; ?>">
                                            <i class="bi bi-cash"></i> Mark Paid
                                        </button>
                                    <?php else: ?>
                                        <span class="badge bg-success p-2"><i class="bi bi-check-circle"></i> Payment Received</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center p-5">
                        <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                        <h5>No Confirmed Bookings</h5>
                        <p class="mb-0">There are no confirmed bookings at the moment.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <?php require('inc/scripts.php'); ?>
    
    <script>
    // Custom alert function
    function alert(type, msg) {
        let bgColor = type === 'success' ? '#28a745' : '#dc3545';
        let alertDiv = document.createElement('div');
        alertDiv.className = 'custom-alert';
        alertDiv.style.backgroundColor = bgColor;
        alertDiv.style.color = 'white';
        alertDiv.style.padding = '15px 20px';
        alertDiv.style.borderRadius = '5px';
        alertDiv.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        alertDiv.innerHTML = '<i class="bi bi-' + (type === 'success' ? 'check-circle' : 'exclamation-triangle') + ' me-2"></i>' + msg;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
    
    function mark_as_paid(id) {
        if(confirm('Mark this booking as paid?\n\nIMPORTANT: This should only be done AFTER the guest has checked out and paid at the hotel.')) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/bookings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if(this.responseText == '1') {
                    alert('success', 'Booking marked as paid! Revenue updated.');
                    setTimeout(() => {
                        location.reload();
                    }, 1500);
                } else if(this.responseText == 'cannot_paid_before_checkout') {
                    alert('error', 'Cannot mark as paid before check-out date! Guest must complete their stay first.');
                } else if(this.responseText == 'not_confirmed') {
                    alert('error', 'Booking must be confirmed first before marking as paid.');
                } else if(this.responseText == 'already_paid') {
                    alert('error', 'This booking is already marked as paid.');
                } else {
                    alert('error', 'Error: ' + this.responseText);
                }
            }
            xhr.send('mark_as_paid=' + id);
        }
    }
    
    // Filter function
    function filterBookings(filter) {
        let items = document.querySelectorAll('.booking-item');
        let allBtn = document.getElementById('filter-all');
        let unpaidBtn = document.getElementById('filter-unpaid');
        let paidBtn = document.getElementById('filter-paid');
        let readyBtn = document.getElementById('filter-ready');
        
        // Update active button
        [allBtn, unpaidBtn, paidBtn, readyBtn].forEach(btn => btn.classList.remove('active'));
        
        switch(filter) {
            case 'all':
                allBtn.classList.add('active');
                items.forEach(item => item.style.display = 'block');
                break;
            case 'unpaid':
                unpaidBtn.classList.add('active');
                items.forEach(item => {
                    item.style.display = item.dataset.status === 'unpaid' ? 'block' : 'none';
                });
                break;
            case 'paid':
                paidBtn.classList.add('active');
                items.forEach(item => {
                    item.style.display = item.dataset.status === 'paid' ? 'block' : 'none';
                });
                break;
            case 'ready':
                readyBtn.classList.add('active');
                items.forEach(item => {
                    item.style.display = item.dataset.ready === 'ready' ? 'block' : 'none';
                });
                break;
        }
    }
    </script>
</body>
</html>