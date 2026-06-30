<?php 
require('inc/essentials.php');
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Users</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php');?>

<div class="container-fluid" id="main-content">
  <div class="row">
    <div class="col-lg-10 ms-auto p-4 overflow-hidden">
        <h3 class="mb-4">USERS</h3>
        
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover border">
                        <thead>
                            <tr class="bg-dark text-light">
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Verified</th>
                                <th>Registered</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="users-data">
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
function get_users() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/users_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('users-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_users');
}

function toggle_status(id, current) {
    let status = current == 1 ? 0 : 1;
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/users_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.responseText == 1) {
            alert('success', 'Status updated!');
            get_users();
        } else {
            alert('error', 'Server Down!');
        }
    }
    
    xhr.send('toggle_status='+id);
}

function delete_user(id) {
    if(confirm("Are you sure you want to delete this user? All their bookings will also be deleted.")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/users_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == 1) {
                alert('success', 'User deleted!');
                get_users();
            } else if(this.responseText == 'booking_found') {
                alert('error', 'User has active bookings!');
            } else {
                alert('error', 'Server Down!');
            }
        }
        
        xhr.send('delete_user='+id);
    }
}

window.onload = function() {
    get_users();
}
</script>
</body>
</html>