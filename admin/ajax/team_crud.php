<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Define paths
define('TEAM_FOLDER', 'C:/xamppp/htdocs/website/images/team/');
define('TEAM_URL', '../images/team/'); // Changed from '../../images/team/' to '../images/team/'

// Create folder if it doesn't exist
if (!file_exists(TEAM_FOLDER)) {
    mkdir(TEAM_FOLDER, 0777, true);
}

// Add team member
if(isset($_POST['add_team'])) {
    $frm_data = filter_data($_POST);
    
    if(!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        echo 'no_file';
        exit;
    }
    
    $img_r = upload_image($_FILES['image'], TEAM_FOLDER);
    
    if($img_r == 'inv_img') {
        echo 'inv_img';
        exit;
    } else if($img_r == 'inv_size') {
        echo 'inv_size';
        exit;
    } else if($img_r == 'upd_failed') {
        echo 'upd_failed';
        exit;
    } else {
        $q = "INSERT INTO `team_details`(`name`, `picture`) VALUES (?,?)";
        $values = [$frm_data['name'], $img_r];
        $res = insert_data($q, $values, 'ss');
        echo $res;
        exit;
    }
}

// Get all team members
if(isset($_POST['get_team'])) {
    $res = selectAll('team_details');
    $data = "";
    $i = 1;
    
    if(mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
            // Fix the image URL path
            $image_url = '../images/team/' . $row['picture']; // Changed from TEAM_URL
            $full_server_path = TEAM_FOLDER . $row['picture'];
            $file_exists = file_exists($full_server_path) ? 'Yes' : 'No';
            $file_size = $file_exists == 'Yes' ? filesize($full_server_path) . ' bytes' : 'N/A';
            
            $data .= "
                <tr class='align-middle'>
                    <td>$i</td>
                    <td>
                        <img src='$image_url' width='60px' height='60px' style='object-fit: cover; border-radius: 5px; border: 1px solid #ddd;' 
                             onerror=\"this.onerror=null; this.src='../images/team/default-team.jpg';\">
                        <br>
                        <small>File: {$row['picture']}</small>
                        <br>
                        <small>Exists: $file_exists | Size: $file_size</small>
                    </td>
                    <td>{$row['name']}</td>
                    <td>
                        <button class='btn btn-sm btn-primary shadow-none' onclick='edit_team({$row['sr_no']})'>
                            <i class='bi bi-pencil-square'></i>
                        </button>
                        <button class='btn btn-sm btn-danger shadow-none' onclick='rem_team({$row['sr_no']})'>
                            <i class='bi bi-trash'></i> Delete
                        </button>
                    </td>
                </tr>
            ";
            $i++;
        }
    } else {
        $data = "<tr><td colspan='4' class='text-center py-4'>No team members found</td></tr>";
    }
    
    echo $data;
    exit;
}

// Get single team member for editing
if(isset($_POST['get_team_member'])) {
    $frm_data = filter_data($_POST);
    $q = "SELECT * FROM `team_details` WHERE `sr_no`=?";
    $values = [$frm_data['get_team_member']];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        $data['image_path'] = '../images/team/' . $data['picture']; // Fixed path
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Member not found']);
    }
    exit;
}

// Update team member
if(isset($_POST['edit_team'])) {
    $frm_data = filter_data($_POST);
    $team_id = $frm_data['team_id'];
    $name = $frm_data['name'];
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $img_r = upload_image($_FILES['image'], TEAM_FOLDER);
        
        if($img_r == 'inv_img') {
            echo 'inv_img';
            exit;
        } else if($img_r == 'inv_size') {
            echo 'inv_size';
            exit;
        } else if($img_r == 'upd_failed') {
            echo 'upd_failed';
            exit;
        } else {
            // Delete old image
            $q = "SELECT `picture` FROM `team_details` WHERE `sr_no`=?";
            $res = select_data($q, [$team_id], 'i');
            if(mysqli_num_rows($res) > 0) {
                $old_img = mysqli_fetch_assoc($res)['picture'];
                if(file_exists(TEAM_FOLDER . $old_img)) {
                    unlink(TEAM_FOLDER . $old_img);
                }
            }
            
            $q = "UPDATE `team_details` SET `name`=?, `picture`=? WHERE `sr_no`=?";
            $values = [$name, $img_r, $team_id];
            $res = update_data($q, $values, 'ssi');
            echo $res;
            exit;
        }
    } else {
        $q = "UPDATE `team_details` SET `name`=? WHERE `sr_no`=?";
        $values = [$name, $team_id];
        $res = update_data($q, $values, 'si');
        echo $res;
        exit;
    }
}

// Delete team member
if(isset($_POST['rem_team'])) {
    $frm_data = filter_data($_POST);
    $values = [$frm_data['rem_team']];
    
    // Delete image file
    $q = "SELECT `picture` FROM `team_details` WHERE `sr_no`=?";
    $res = select_data($q, $values, 'i');
    if(mysqli_num_rows($res) > 0) {
        $img = mysqli_fetch_assoc($res)['picture'];
        if(file_exists(TEAM_FOLDER . $img)) {
            unlink(TEAM_FOLDER . $img);
        }
    }
    
    $q = "DELETE FROM `team_details` WHERE `sr_no`=?";
    $res = delete_data($q, $values, 'i');
    echo $res;
    exit;
}
?>