<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Get all users
if(isset($_POST['get_users'])) {
    $q = "SELECT * FROM user_cred ORDER BY id DESC";
    $res = mysqli_query($con, $q);
    
    $i = 1;
    $data = "";
    
    while($row = mysqli_fetch_assoc($res)) {
        $status_badge = ($row['status'] == 1) ? 
            '<span class="badge bg-success">Active</span>' : 
            '<span class="badge bg-danger">Inactive</span>';
            
        $verified_badge = ($row['is_verified'] == 1) ? 
            '<span class="badge bg-success">Verified</span>' : 
            '<span class="badge bg-warning">Unverified</span>';
        
        $data .= "
            <tr class='align-middle'>
                <td>$i</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>$status_badge</td>
                <td>$verified_badge</td>
                <td>" . date('d-m-Y', strtotime($row['created_at'])) . "</td>
                <td>
                    <button type='button' onclick='toggle_status({$row['id']}, {$row['status']})' class='btn btn-sm btn-primary shadow-none'>
                        Toggle Status
                    </button>
                    <button type='button' onclick='delete_user({$row['id']})' class='btn btn-sm btn-danger shadow-none'>
                        <i class='bi bi-trash'></i>
                    </button>
                </td>
            </tr>
        ";
        $i++;
    }
    echo $data;
}

// Toggle user status
if(isset($_POST['toggle_status'])) {
    $user_id = $_POST['toggle_status'];
    
    // Get current status
    $q = "SELECT status FROM user_cred WHERE id=?";
    $values = [$user_id];
    $res = select_data($q, $values, 'i');  //  FIXED: select_data()
    $row = mysqli_fetch_assoc($res);
    
    $new_status = ($row['status'] == 1) ? 0 : 1;
    
    // Update status
    $q = "UPDATE user_cred SET status=? WHERE id=?";
    $values = [$new_status, $user_id];
    $res = update_data($q, $values, 'ii');  //  FIXED: update_data()
    echo $res;
}

// Delete user
if(isset($_POST['delete_user'])) {
    $user_id = $_POST['delete_user'];
    $values = [$user_id];
    
    // Check if user has bookings
    $check_q = "SELECT * FROM booking_order WHERE user_id=?";
    $check_res = select_data($check_q, $values, 'i');  //  FIXED: select_data()
    
    if(mysqli_num_rows($check_res) > 0) {
        echo 'booking_found';
        exit;
    }
    
    // Delete user
    $q = "DELETE FROM user_cred WHERE id=?";
    $res = delete_data($q, $values, 'i');  //  FIXED: delete_data()
    echo $res;
}
?>