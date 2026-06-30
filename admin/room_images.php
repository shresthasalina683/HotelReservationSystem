<?php 
require('inc/essentials.php');
require('inc/db_config.php');
adminLogin();   

// Get room ID from URL
$room_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($room_id == 0) {
    header('Location: rooms.php');
    exit;
}

// Get room details
$con = $GLOBALS['con'];
$q = "SELECT * FROM rooms WHERE id = ?";
$values = [$room_id];
$res = select_data($q, $values, 'i');

if(mysqli_num_rows($res) == 0) {
    header('Location: rooms.php');
    exit;
}

$room = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Room Images</title>
    <?php require('inc/links.php'); ?>
    <style>
        .image-card { position: relative; transition: 0.3s; }
        .image-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .thumbnail-badge {
            position: absolute; top: 10px; left: 10px; z-index: 10;
            background: #ffc107; color: #000; padding: 5px 10px;
            border-radius: 20px; font-size: 12px; font-weight: bold;
        }
    </style>
</head>
<body class="bg-light">
    <?php require('inc/header.php'); ?>
    
    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">ROOM IMAGES - <?php echo htmlspecialchars($room['name']); ?></h3>
                
                <!-- Room Info -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h5>Room ID: <?php echo $room_id; ?></h5>
                                <p class="mb-0">Manage images for this room</p>
                            </div>
                            <a href="rooms.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Rooms
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Upload Form -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Upload New Image</h5>
                        <form id="image_form" enctype="multipart/form-data">
                            <input type="hidden" name="room_id" value="<?php echo $room_id; ?>">
                            <div class="row">
                                <div class="col-md-8">
                                    <input type="file" name="image" id="image_input" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                                </div>
                                <div class="col-md-4">
                                    <button type="submit" class="btn btn-dark w-100">
                                        <i class="bi bi-upload"></i> Upload
                                    </button>
                                </div>
                            </div>
                            <div id="image_preview" class="mt-2" style="display: none;">
                                <img src="" style="max-width: 200px; max-height: 100px; border: 1px solid #ddd; border-radius: 5px;">
                            </div>
                            <small class="text-muted">Max 2MB. JPG, PNG, WEBP only.</small>
                        </form>
                    </div>
                </div>
                
                <!-- Images Grid -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Room Images</h5>
                        <div id="image-grid" class="row g-3">
                            <div class="col-12 text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require('inc/scripts.php'); ?>
    
    <script>
    let image_form = document.getElementById('image_form');
    let image_input = document.getElementById('image_input');
    let image_preview = document.getElementById('image_preview');
    
    // Preview image
    image_input.addEventListener('change', function() {
        if(this.files && this.files[0]) {
            let reader = new FileReader();
            reader.onload = function(e) {
                image_preview.style.display = 'block';
                image_preview.querySelector('img').src = e.target.result;
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
    
   // Load images
function load_images() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/room_images_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        document.getElementById('image-grid').innerHTML = this.responseText;
    }
    xhr.send('get_images=<?php echo $room_id; ?>');
}
    
    // Upload image
    image_form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        let data = new FormData();
        data.append('room_id', <?php echo $room_id; ?>);
        data.append('image', image_input.files[0]);
        data.append('add_image', '');
        
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/room_images_crud.php", true);
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('Image added successfully!');
                image_form.reset();
                image_preview.style.display = 'none';
                load_images();
            } else {
                alert('Error: ' + this.responseText);
            }
        }
        xhr.send(data);
    });
    
    // Delete image
    function rem_image(id) {
        if(confirm('Delete this image?')) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/room_images_crud.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.onload = function() {
                if(this.responseText == '1') {
                    load_images();
                }
            }
            xhr.send('rem_image=' + id);
        }
    }
    
    // Set as thumbnail
    function thumb_image(id, room_id) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/room_images_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if(this.responseText == '1') {
                load_images();
            }
        }
        xhr.send('thumb_image=' + id + '&room_id=' + room_id);
    }
    
    // Load on page load
    window.onload = function() {
        load_images();
    }
    </script>
</body>
</html>