<?php 
require('inc/essentials.php');
require('inc/db_config.php');
require('../inc/frontend.php'); // Added for currency function
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Dashboard</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php');?>

<div class="container-fluid" id="main-content">
  <div class="row">
    <div class="col-lg-10 ms-auto p-4 overflow-hidden">
        <h3 class="mb-4">DASHBOARD</h3>
        
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Total Bookings</h5>
                                <h2 class="mb-0" id="total_bookings">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">New Bookings</h5>
                                <h2 class="mb-0" id="new_bookings">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Active Bookings</h5>
                                <h2 class="mb-0" id="active_bookings">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Cancelled</h5>
                                <h2 class="mb-0" id="cancelled_bookings">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-secondary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Total Revenue</h5>
                                <h2 class="mb-0" id="total_revenue"><?php echo getCurrencySymbol(); ?>0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">Total Users</h5>
                                <h2 class="mb-0" id="total_users">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5 class="card-title">New Users</h5>
                                <h2 class="mb-0" id="new_users">0</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-primary">
                    <div class="card-body">
                        <h5 class="card-title">Queries</h5>
                        <h3 id="total_queries">0</h3>
                        <small class="text-muted">Unseen: <span id="unseen_queries">0</span></small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card border-success">
                    <div class="card-body">
                        <h5 class="card-title">Reviews</h5>
                        <h3 id="total_reviews">0</h3>
                        <small class="text-muted">Avg Rating: <span id="avg_rating">0</span>/5</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h5>Monthly Bookings</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="bookingChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        <h5>Monthly Revenue</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Bookings (WITH CHECK-OUT DATE ADDED) -->
        <div class="card">
            <div class="card-header">
                <h5>Recent Bookings</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Room</th>
                                <th>Check-in</th>
                                <th>Check-out</th> <!-- NEW COLUMN ADDED -->
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="recent-bookings">
                            <tr>
                                <td colspan="7" class="text-center">Loading...</td> <!-- Updated from colspan="6" to colspan="7" -->
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
    </div>
  </div>
</div>

<?php require('inc/scripts.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let bookingChart, revenueChart;

function get_stats() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/dashboard_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        let data = JSON.parse(this.responseText);
        
        document.getElementById('total_bookings').textContent = data.total_bookings;
        document.getElementById('new_bookings').textContent = data.new_bookings;
        document.getElementById('active_bookings').textContent = data.active_bookings;
        document.getElementById('cancelled_bookings').textContent = data.cancelled_bookings;
        document.getElementById('total_revenue').textContent = '<?php echo getCurrencySymbol(); ?>' + data.total_revenue;
        document.getElementById('total_users').textContent = data.total_users;
        document.getElementById('new_users').textContent = data.new_users;
        document.getElementById('total_queries').textContent = data.total_queries;
        document.getElementById('unseen_queries').textContent = data.unseen_queries;
        document.getElementById('total_reviews').textContent = data.total_reviews;
        document.getElementById('avg_rating').textContent = data.avg_rating;
    }
    
    xhr.send('get_stats');
}

function get_chart_data() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/dashboard_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        let data = JSON.parse(this.responseText);
        
        // Booking Chart
        if(bookingChart) bookingChart.destroy();
        bookingChart = new Chart(document.getElementById('bookingChart'), {
            type: 'line',
            data: {
                labels: data.months,
                datasets: [{
                    label: 'Bookings',
                    data: data.booking_data,
                    borderColor: 'rgb(75, 192, 192)',
                    tension: 0.1
                }]
            }
        });
        
        // Revenue Chart
        if(revenueChart) revenueChart.destroy();
        revenueChart = new Chart(document.getElementById('revenueChart'), {
            type: 'bar',
            data: {
                labels: data.months,
                datasets: [{
                    label: 'Revenue (<?php echo getCurrencySymbol(); ?>)',
                    data: data.revenue_data,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgb(54, 162, 235)',
                    borderWidth: 1
                }]
            }
        });
    }
    
    xhr.send('get_chart_data');
}

function get_recent_bookings() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/dashboard_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('recent-bookings').innerHTML = this.responseText;
    }
    
    xhr.send('get_recent_bookings');
}

window.onload = function() {
    get_stats();
    get_chart_data();
    get_recent_bookings();
    
    // Refresh stats every 30 seconds
    setInterval(get_stats, 30000);
}
</script>
</body>
</html>