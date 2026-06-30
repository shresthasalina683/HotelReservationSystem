<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Add room features
if(isset($_POST['add_features'])) {
    $frm_data = filteration($_POST);
    $room_id = $frm_data['room_id'];
    
    // Delete existing features
    $q = "DELETE FROM room_features WHERE room_id=?";
    $values = [$room_id];
    delete($q, $values, 'i');
    
    // Add new features
    if(!empty($frm_data['features'])) {
        $features = $frm_data['features'];
        foreach($features as $feat_id) {
            $q = "INSERT INTO room_features (room_id, features_id) VALUES (?, ?)";
            $values = [$room_id, $feat_id];
            insert($q, $values, 'ii');
        }
    }
    echo 1;
}

// Add room facilities
if(isset($_POST['add_facilities'])) {
    $frm_data = filteration($_POST);
    $room_id = $frm_data['room_id'];
    
    // Delete existing facilities
    $q = "DELETE FROM room_facilities WHERE room_id=?";
    $values = [$room_id];
    delete($q, $values, 'i');
    
    // Add new facilities
    if(!empty($frm_data['facilities'])) {
        $facilities = $frm_data['facilities'];
        foreach($facilities as $fac_id) {
            $q = "INSERT INTO room_facilities (room_id, facilities_id) VALUES (?, ?)";
            $values = [$room_id, $fac_id];
            insert($q, $values, 'ii');
        }
    }
    echo 1;
}
?>