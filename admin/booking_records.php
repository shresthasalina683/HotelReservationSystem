<?php 
require('inc/essentials.php');
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Booking Records</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">BOOKING RECORDS</h3>
            
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover border text-center">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Room</th>
                                    <th>Stay Period</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="records-data">
                                <tr>
                                    <td colspan="8" class="text-center">Loading...</td>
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    get_booking_records();
});

function get_booking_records() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/bookings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('records-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_booking_records');
}

function view_booking(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/bookings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        let data = JSON.parse(this.responseText);
        let html = `
            <p><strong>Order ID:</strong> ${data.order_id}</p>
            <p><strong>Customer:</strong> ${data.user_name}</p>
            <p><strong>Email:</strong> ${data.user_email}</p>
            <p><strong>Phone:</strong> ${data.user_phone}</p>
            <p><strong>Room:</strong> ${data.room_name}</p>
            <p><strong>Check-in:</strong> ${data.check_in}</p>
            <p><strong>Check-out:</strong> ${data.check_out}</p>
            <p><strong>Adults:</strong> ${data.adults}</p>
            <p><strong>Children:</strong> ${data.children}</p>
            <p><strong>Total:</strong> ₹${data.total_price}</p>
            <p><strong>Address:</strong> ${data.address}</p>
            <p><strong>Status:</strong> ${data.booking_status}</p>
        `;
        
        Swal.fire({
            title: 'Booking Details',
            html: html,
            icon: 'info',
            width: '600px',
            confirmButtonText: 'Close'
        });
    }
    
    xhr.send('get_booking=' + id);
}
</script>
</body>
</html>