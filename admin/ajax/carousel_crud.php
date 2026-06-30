<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Define paths
define('CAROUSEL_FOLDER', 'C:/xamppp/htdocs/website/images/carousel/');
define('CAROUSEL_URL', '/website/images/carousel/'); // Absolute URL path from root

// Create folder if it doesn't exist
if (!file_exists(CAROUSEL_FOLDER)) {
    mkdir(CAROUSEL_FOLDER, 0777, true);
}

// Add carousel item
if(isset($_POST['add_carousel'])) {
    $frm_data = filter_data($_POST);
    
    if(!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        echo 'no_file';
        exit;
    }
    
    $img_r = upload_image($_FILES['image'], CAROUSEL_FOLDER);
    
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
        $q = "INSERT INTO `carousel`(`image`, `title`, `description`, `btn_text`, `btn_link`) VALUES (?,?,?,?,?)";
        $values = [
            $img_r,
            $frm_data['title'],
            $frm_data['description'],
            $frm_data['btn_text'],
            $frm_data['btn_link']
        ];
        $res = insert_data($q, $values, 'sssss');
        echo $res;
        exit;
    }
}
// Get all carousel items
if(isset($_POST['get_carousel'])) {
    $res = selectAll('carousel');
    $data = "";
    $i = 1;
    
    if(mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
            // FIXED: Use the correct CAROUSEL_URL path
            $image_url = CAROUSEL_URL . $row['image'];
            
            // Check if file exists on server
            $full_path = CAROUSEL_FOLDER . $row['image'];
            $file_exists = file_exists($full_path) ? 'Yes' : 'No';
            $file_size = file_exists($full_path) ? round(filesize($full_path)/1024, 2) . ' KB' : 'N/A';
            
            $status_badge = ($row['status'] == 1) ? 
                '<span class="badge bg-success">Active</span>' : 
                '<span class="badge bg-danger">Inactive</span>';
            
            $data .= "
                <tr class='align-middle'>
                    <td>$i</td>
                    <td>
                        <img src='$image_url' width='100px' height='60px' style='object-fit: cover; border-radius: 5px; border: 2px solid green;' 
                             onerror=\"this.onerror=null; this.src='/website/images/carousel/default-carousel.jpg';\">
                        <br>
                        <small><strong>File:</strong> {$row['image']}</small>
                        <br>
                        <small><strong>Exists:</strong> $file_exists</small>
                        <br>
                        <small><strong>Size:</strong> $file_size</small>
                        <br>
                        <small><strong>Path:</strong> $image_url</small>
                    </td>
                    <td>{$row['title']}</td>
                    <td>" . substr($row['description'], 0, 50) . "...</td>
                    <td>$status_badge</td>
                    <td>
                        <button onclick='toggle_status({$row['id']}, {$row['status']})' class='btn btn-sm btn-warning shadow-none'>
                            <i class='bi bi-toggle-on'></i>
                        </button>
                        <button onclick='edit_carousel({$row['id']})' class='btn btn-sm btn-primary shadow-none'>
                            <i class='bi bi-pencil-square'></i>
                        </button>
                        <button onclick='rem_carousel({$row['id']})' class='btn btn-sm btn-danger shadow-none'>
                            <i class='bi bi-trash'></i> Delete
                        </button>
                    </td>
                </tr>
            ";
            $i++;
        }
    } else {
        $data = "<tr><td colspan='6' class='text-center py-4'>No carousel items found</td></tr>";
    }
    
    echo $data;
    exit;
}

// Get single carousel item for editing
if(isset($_POST['get_carousel_item'])) {
    $frm_data = filter_data($_POST);
    $q = "SELECT * FROM `carousel` WHERE `id`=?";
    $values = [$frm_data['get_carousel_item']];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $data = mysqli_fetch_assoc($res);
        // FIXED: Use CAROUSEL_URL for the image path
        $data['image_path'] = CAROUSEL_URL . $data['image'];
        echo json_encode($data);
    } else {
        echo json_encode(['error' => 'Item not found']);
    }
    exit;
}
// Update carousel item
if(isset($_POST['edit_carousel'])) {
    $frm_data = filter_data($_POST);
    $item_id = $frm_data['item_id'];
    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $img_r = upload_image($_FILES['image'], CAROUSEL_FOLDER);
        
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
            $q = "SELECT `image` FROM `carousel` WHERE `id`=?";
            $res = select_data($q, [$item_id], 'i');
            if(mysqli_num_rows($res) > 0) {
                $old_img = mysqli_fetch_assoc($res)['image'];
                if(file_exists(CAROUSEL_FOLDER . $old_img)) {
                    unlink(CAROUSEL_FOLDER . $old_img);
                }
            }
            
            $q = "UPDATE `carousel` SET `image`=?, `title`=?, `description`=?, `btn_text`=?, `btn_link`=? WHERE `id`=?";
            $values = [
                $img_r,
                $frm_data['title'],
                $frm_data['description'],
                $frm_data['btn_text'],
                $frm_data['btn_link'],
                $item_id
            ];
            $res = update_data($q, $values, 'sssssi');
            echo $res;
            exit;
        }
    } else {
        $q = "UPDATE `carousel` SET `title`=?, `description`=?, `btn_text`=?, `btn_link`=? WHERE `id`=?";
        $values = [
            $frm_data['title'],
            $frm_data['description'],
            $frm_data['btn_text'],
            $frm_data['btn_link'],
            $item_id
        ];
        $res = update_data($q, $values, 'ssssi');
        echo $res;
        exit;
    }
}

// Toggle carousel status
if(isset($_POST['toggle_status'])) {
    $frm_data = filter_data($_POST);
    $new_status = ($frm_data['current'] == 1) ? 0 : 1;
    
    $q = "UPDATE `carousel` SET `status`=? WHERE `id`=?";
    $values = [$new_status, $frm_data['toggle_status']];
    $res = update_data($q, $values, 'ii');
    echo $res;
    exit;
}

// Delete carousel item
if(isset($_POST['rem_carousel'])) {
    $frm_data = filter_data($_POST);
    $values = [$frm_data['rem_carousel']];
    
    // Delete image file
    $q = "SELECT `image` FROM `carousel` WHERE `id`=?";
    $res = select_data($q, $values, 'i');
    if(mysqli_num_rows($res) > 0) {
        $img = mysqli_fetch_assoc($res)['image'];
        if(file_exists(CAROUSEL_FOLDER . $img)) {
            unlink(CAROUSEL_FOLDER . $img);
        }
    }
    
    $q = "DELETE FROM `carousel` WHERE `id`=?";
    $res = delete_data($q, $values, 'i');
    echo $res;
    exit;
}
?>