<?php
session_start();

// Fix paths - use correct relative paths
require('inc/essentials.php');
require('inc/db_config.php');

if (isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] === true) {
   redirect('dashboard.php');
}

// Define alert function if not in essentials.php
if (!function_exists('alert')) {
    function alert($type, $msg) {
        echo <<<alert
            <div class="alert alert-$type alert-dismissible fade show custom-alert" role="alert">
                <strong class="me-3">$msg</strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        alert;
    }
}

// Define redirect function if not in essentials.php
if (!function_exists('redirect')) {
    function redirect($page) {
        echo "<script>window.location.href='$page';</script>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>
    <?php require('inc/links.php'); ?>
    <style>
        div.login-form {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
        }
        .custom-bg {
            background-color: #2c3e50;
        }
        .custom-bg:hover {
            background-color: #1a252f;
        }
        .custom-alert {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
        }
    </style>
</head>
<body class="bg-light">

<div class="login-form text-center rounded bg-white shadow overflow-hidden">
    <form method="POST">
        <h4 class="bg-dark text-white py-3">ADMIN LOGIN PANEL</h4>
        <div class="p-4">
            <div class="mb-3">
                <input name="admin_name" required type="text" class="form-control shadow-none text-center" 
                       placeholder="Admin Name" autocomplete="off">
            </div>
            <div class="mb-4">
                <input name="admin_pass" required type="password" class="form-control shadow-none text-center" 
                       placeholder="Password" autocomplete="off">
            </div>
            <button name="login" type="submit" class="btn text-white shadow-none custom-bg px-4">LOGIN</button>
        </div>
    </form>
</div>

<?php 
if(isset($_POST['login'])) {
    $frm_data = filter_data($_POST);
    
    // Use prepared statement to prevent SQL injection
    $query = "SELECT * FROM `admin_cred` WHERE `admin_name` = ? AND `admin_pass` = ?";
    $values = [$frm_data['admin_name'], $frm_data['admin_pass']];
    
    $res = select_data($query, $values, "ss");
    
    if($res && $res->num_rows == 1) {
        $row = mysqli_fetch_assoc($res);
        
        $_SESSION['adminLogin'] = true;
        $_SESSION['adminId'] = $row['sr_no'];
        
        redirect('dashboard.php');
    } else {
        echo '<div class="custom-alert">';
        alert('danger', 'Login failed - Invalid Credentials!');
        echo '</div>';
    }
}
?>

<?php require('inc/scripts.php'); ?>
</body>
</html>