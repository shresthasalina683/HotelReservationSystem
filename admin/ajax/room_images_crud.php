<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// FIXED: Using single images folder
define('ROOMS_FOLDER', '../../images/'); // Physical path for uploads
define('ROOMS_URL', '/website/images/'); // URL path for images

// Create folder if it doesn't exist
if (!file_exists(ROOMS_FOLDER)) {
    mkdir(ROOMS_FOLDER, 0777, true);
}

// Add image
if(isset($_POST['add_image'])) {
    $room_id = (int)$_POST['room_id'];
    
    if(!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
        echo 'no_file';
        exit;
    }
    
    $img_r = upload_image($_FILES['image'], ROOMS_FOLDER);
    
    if($img_r == 'inv_img') {
        echo 'inv_img';
    } else if($img_r == 'inv_size') {
        echo 'inv_size';
    } else if($img_r == 'upd_failed') {
        echo 'upd_failed';
    } else {
        $q = "INSERT INTO room_images (room_id, image) VALUES (?, ?)";
        $values = [$room_id, $img_r];
        $res = insert_data($q, $values, 'is');
        echo $res;
    }
    exit;
}

// Get images
if(isset($_POST['get_images'])) {
    $room_id = (int)$_POST['get_images'];
    
    $q = "SELECT * FROM room_images WHERE room_id=? ORDER BY thumb DESC, id DESC";
    $values = [$room_id];
    $res = select_data($q, $values, 'i');
    
    $path = ROOMS_URL;
    $data = "";
    
    if(mysqli_num_rows($res) > 0) {
        while($row = mysqli_fetch_assoc($res)) {
            $thumb_badge = ($row['thumb'] == 1) ? 
                '<div class="thumbnail-badge"><i class="bi bi-star-fill"></i> Thumbnail</div>' : '';
            
            $data .= "
                <div class='col-md-4 col-lg-3 mb-3'>
                    <div class='card image-card border-0 shadow position-relative'>
                        {$thumb_badge}
                        <img src='{$path}{$row['image']}' class='card-img-top' 
                             style='height: 150px; object-fit: cover;'
                             onerror=\"this.onerror=null; this.src='{$path}default-room.jpg';\">
                        <div class='card-body text-center p-2'>
                            <div class='btn-group btn-group-sm w-100'>
                                <button type='button' onclick='rem_image({$row['id']})' class='btn btn-danger'>
                                    <i class='bi bi-trash'></i> Delete
                                </button>
                                <button type='button' onclick='thumb_image({$row['id']}, {$row['room_id']})' class='btn btn-info'>
                                    <i class='bi bi-star-fill'></i> Thumb
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            ";
        }
    } else {
        $data = "<div class='col-12'><div class='alert alert-info text-center'>
                    No images found. Upload some images!
                </div></div>";
    }
    
    echo $data;
    exit;
}

// Delete image
if(isset($_POST['rem_image'])) {
    $image_id = (int)$_POST['rem_image'];
    
    $q = "SELECT image FROM room_images WHERE id=?";
    $values = [$image_id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        $image_path = ROOMS_FOLDER . $row['image'];
        
        if(file_exists($image_path)) {
            unlink($image_path);
        }
        
        $q = "DELETE FROM room_images WHERE id=?";
        $res = delete_data($q, $values, 'i');
        echo $res;
    } else {
        echo '0';
    }
    exit;
}

// Set thumbnail
if(isset($_POST['thumb_image'])) {
    $image_id = (int)$_POST['thumb_image'];
    $room_id = (int)$_POST['room_id'];
    
    // Remove previous thumbnail
    $q = "UPDATE room_images SET thumb=0 WHERE room_id=?";
    $values = [$room_id];
    update_data($q, $values, 'i');
    
    // Set new thumbnail
    $q = "UPDATE room_images SET thumb=1 WHERE id=?";
    $values = [$image_id];
    $res = update_data($q, $values, 'i');
    echo $res;
    exit;
}
?>