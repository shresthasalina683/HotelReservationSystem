<?php 
require('inc/essentials.php');
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Refund Bookings</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">REFUND BOOKINGS</h3>
            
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
                                    <th>Check-in</th>
                                    <th>Check-out</th>
                                    <th>Amount</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="refund-data">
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
    get_refund_bookings();
});

function get_refund_bookings() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/bookings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('refund-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_refund_bookings');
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
            <p><strong>Amount:</strong> ₹${data.total_price}</p>
        `;
        
        let modalBody = document.createElement('div');
        modalBody.innerHTML = html;
        modalBody.className = 'p-3';
        
        Swal.fire({
            title: 'Booking Details',
            html: modalBody,
            icon: 'info',
            confirmButtonText: 'Close'
        });
    }
    
    xhr.send('get_booking=' + id);
}

function process_refund(id) {
    Swal.fire({
        title: 'Process Refund?',
        text: "This will mark the booking as refunded",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Yes, process refund'
    }).then((result) => {
        if (result.isConfirmed) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/bookings_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                if(this.responseText == '1') {
                    Swal.fire('Success!', 'Refund processed successfully', 'success');
                    get_refund_bookings();
                } else {
                    Swal.fire('Error!', 'Failed to process refund', 'error');
                }
            }
            
            xhr.send('process_refund=' + id);
        }
    });
}
</script>
</body>
</html>