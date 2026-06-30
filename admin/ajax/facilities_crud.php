<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Add facility
if(isset($_POST['add_facility'])) {
    $frm_data = filter_data($_POST);
    $q = "INSERT INTO facilities (name, icon) VALUES (?, ?)";
    $values = [$frm_data['name'], $frm_data['icon']];
    $res = insert_data($q, $values, 'ss');
    echo $res;
}

// Get all facilities
if(isset($_POST['get_facilities'])) {
    $res = selectAll('facilities');
    $i = 1;
    $data = "";
    while($row = mysqli_fetch_assoc($res)) {
        $data .= "
            <tr class='align-middle'>
                <td>$i</td>
                <td>$row[name]</td>
                <td><i class='$row[icon] fs-4'></i></td>
                <td>
                    <button type='button' onclick='rem_facility($row[id])' class='btn btn-danger btn-sm shadow-none'>
                        <i class='bi bi-trash'></i> Delete
                    </button>
                </td>
            </tr>
        ";
        $i++;
    }
    echo $data;
}

// Delete facility
if(isset($_POST['rem_facility'])) {
    $frm_data = filter_data($_POST);
    $values = [$frm_data['rem_facility']];
    
    // Check if facility is used in rooms
    $check_q = "SELECT * FROM room_facilities WHERE facilities_id=?";
    $check_res = select_data($check_q, $values, 'i');
    if(mysqli_num_rows($check_res) > 0) {
        echo 'room_used';
        exit;
    }
    
    $q = "DELETE FROM facilities WHERE id=?";
    $res = delete_data($q, $values, 'i');
    echo $res;
}
?>