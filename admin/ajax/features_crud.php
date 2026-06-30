<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Add feature
if(isset($_POST['add_feature'])) {
    $frm_data = filter_data($_POST);
    $q = "INSERT INTO features (name, icon) VALUES (?, ?)";
    $values = [$frm_data['name'], $frm_data['icon']];
    $res = insert_data($q, $values, 'ss');
    echo $res;
}

// Get all features
if(isset($_POST['get_features'])) {
    $res = selectAll('features');
    $i = 1;
    $data = "";
    while($row = mysqli_fetch_assoc($res)) {
        $data .= "
            <tr class='align-middle'>
                <td>$i</td>
                <td>$row[name]</td>
                <td><i class='$row[icon] fs-4'></i></td>
                <td>
                    <button type='button' onclick='rem_feature($row[id])' class='btn btn-danger btn-sm shadow-none'>
                        <i class='bi bi-trash'></i> Delete
                    </button>
                </td>
            </tr>
        ";
        $i++;
    }
    echo $data;
}

// Delete feature
if(isset($_POST['rem_feature'])) {
    $frm_data = filter_data($_POST);
    $values = [$frm_data['rem_feature']];
    
    // Check if feature is used in rooms
    $check_q = "SELECT * FROM room_features WHERE features_id=?";
    $check_res = select_data($check_q, $values, 'i');
    if(mysqli_num_rows($check_res) > 0) {
        echo 'room_used';
        exit;
    }
    
    $q = "DELETE FROM features WHERE id=?";
    $res = delete_data($q, $values, 'i');
    echo $res;
}
?>