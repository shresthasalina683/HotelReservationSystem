<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Get general settings
if(isset($_POST['get_general'])) {
    $q = "SELECT * FROM `settings` WHERE `sr_no`=?";
    $res = select_data($q, [1], 'i');
    echo json_encode(mysqli_fetch_assoc($res));
}

// Update general settings
if(isset($_POST['upd_general'])) {
    $frm = filter_data($_POST);
    $res = update_data("UPDATE `settings` SET `site_title`=?,`site_about`=? WHERE `sr_no`=?",
        [$frm['site_title'], $frm['site_about'], 1], 'ssi');
    echo $res;
}

// Update shutdown
if(isset($_POST['upd_shutdown'])) {
    $val = ($_POST['upd_shutdown'] == 0) ? 1 : 0;
    echo update_data("UPDATE `settings` SET `shutdown`=? WHERE `sr_no`=?", [$val, 1], 'ii');
}

// Get contact details
if(isset($_POST['get_contacts'])) {
    $q = "SELECT * FROM `contact_details` WHERE `sr_no`=1";
    $res = mysqli_query($con, $q);
    $data = mysqli_fetch_assoc($res);
    echo json_encode($data);
}

// Update contact details
if(isset($_POST['upd_contacts'])) {
    $frm = filter_data($_POST);
    
    $q = "UPDATE `contact_details` SET 
        `address`=?, `gmap`=?, `pn1`=?, `pn2`=?, `email`=?, 
        `fb`=?, `insta`=?, `tw`=?, `iframe`=? 
        WHERE `sr_no`=1";
    
    $values = [
        $frm['address'],
        $frm['gmap'],
        $frm['pn1'],
        $frm['pn2'],
        $frm['email'],
        $frm['fb'],
        $frm['insta'],
        $frm['tw'],
        $frm['iframe']
    ];
    
    $stmt = mysqli_prepare($con, $q);
    mysqli_stmt_bind_param($stmt, 'sssssssss', ...$values);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    
    echo $res;
}
?>