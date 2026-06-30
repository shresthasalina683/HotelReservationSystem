<?php 
require('inc/essentials.php');
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Carousel</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">CAROUSEL MANAGEMENT</h3>
            
            <!-- Add Carousel Button -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0">Carousel Items</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-carousel">
                            <i class="bi bi-plus-square"></i> Add New
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Carousel Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover border text-center">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="carousel-data">
                                <tr>
                                    <td colspan="6" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Carousel Modal -->
<div class="modal fade" id="add-carousel" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog">
        <form id="carousel_s_form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Carousel Item</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Image</label>
                        <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control shadow-none" required>
                        <small class="text-muted">Recommended size: 1920x1080px, Max 2MB</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control shadow-none" placeholder="Enter title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control shadow-none" rows="3" placeholder="Enter description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="btn_text" class="form-control shadow-none" placeholder="e.g., Book Now">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Button Link</label>
                        <input type="text" name="btn_link" class="form-control shadow-none" placeholder="e.g., rooms.php">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Carousel Modal -->
<div class="modal fade" id="edit-carousel" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog">
        <form id="carousel_e_form" enctype="multipart/form-data">
            <input type="hidden" name="item_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Carousel Item</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <img id="preview_img" src="" width="200px" height="100px" style="object-fit: cover; border-radius: 5px;" class="mb-3 border">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Image (Leave empty to keep current)</label>
                        <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control shadow-none">
                        <small class="text-muted">Recommended size: 1920x1080px, Max 2MB</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" class="form-control shadow-none" placeholder="Enter title">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control shadow-none" rows="3" placeholder="Enter description"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Button Text</label>
                        <input type="text" name="btn_text" class="form-control shadow-none" placeholder="e.g., Book Now">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Button Link</label>
                        <input type="text" name="btn_link" class="form-control shadow-none" placeholder="e.g., rooms.php">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white shadow-none">UPDATE</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require('inc/scripts.php'); ?>

<script>
let carousel_s_form = document.getElementById('carousel_s_form');
let carousel_e_form = document.getElementById('carousel_e_form');

// Add Carousel
carousel_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_carousel();
});

function add_carousel() {
    let data = new FormData();
    data.append('image', carousel_s_form.elements['image'].files[0]);
    data.append('title', carousel_s_form.elements['title'].value);
    data.append('description', carousel_s_form.elements['description'].value);
    data.append('btn_text', carousel_s_form.elements['btn_text'].value);
    data.append('btn_link', carousel_s_form.elements['btn_link'].value);
    data.append('add_carousel', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_crud.php", true);
    
    xhr.onload = function() {
        let myModal = document.getElementById('add-carousel');
        let modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        let response = this.responseText.trim();
        
        if(response == '1') {
            alert('success', 'Carousel item added successfully!');
            carousel_s_form.reset();
            get_carousel();
        } else if(response == 'inv_img') {
            alert('error', 'Invalid image format! Only JPG, PNG and WEBP are allowed.');
        } else if(response == 'inv_size') {
            alert('error', 'Image size too large! Max 2MB allowed.');
        } else if(response == 'upd_failed') {
            alert('error', 'Image upload failed!');
        } else if(response == 'no_file') {
            alert('error', 'Please select an image.');
        } else {
            alert('error', 'Server Error: ' + response);
        }
    }
    
    xhr.send(data);
}

// Get Carousel Items
function get_carousel() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('carousel-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_carousel');
}

// Edit Carousel
function edit_carousel(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        let data = JSON.parse(this.responseText);
        
        if(data.error) {
            alert('error', data.error);
            return;
        }
        
        carousel_e_form.elements['item_id'].value = data.id;
        carousel_e_form.elements['title'].value = data.title || '';
        carousel_e_form.elements['description'].value = data.description || '';
        carousel_e_form.elements['btn_text'].value = data.btn_text || '';
        carousel_e_form.elements['btn_link'].value = data.btn_link || '';
        
        document.getElementById('preview_img').src = data.image_path + '?t=' + new Date().getTime();
        
        let myModal = new bootstrap.Modal(document.getElementById('edit-carousel'));
        myModal.show();
    }
    
    xhr.send('get_carousel_item=' + id);
}

// Update Carousel
carousel_e_form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let data = new FormData();
    data.append('item_id', carousel_e_form.elements['item_id'].value);
    data.append('image', carousel_e_form.elements['image'].files[0]);
    data.append('title', carousel_e_form.elements['title'].value);
    data.append('description', carousel_e_form.elements['description'].value);
    data.append('btn_text', carousel_e_form.elements['btn_text'].value);
    data.append('btn_link', carousel_e_form.elements['btn_link'].value);
    data.append('edit_carousel', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_crud.php", true);
    
    xhr.onload = function() {
        let myModal = document.getElementById('edit-carousel');
        let modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        let response = this.responseText.trim();
        
        if(response == '1') {
            alert('success', 'Carousel item updated successfully!');
            get_carousel();
        } else if(response == '0') {
            alert('error', 'No changes made!');
        } else if(response == 'inv_img') {
            alert('error', 'Invalid image format! Only JPG, PNG and WEBP are allowed.');
        } else if(response == 'inv_size') {
            alert('error', 'Image size too large! Max 2MB allowed.');
        } else if(response == 'upd_failed') {
            alert('error', 'Image upload failed!');
        } else {
            alert('error', 'Server Error: ' + response);
        }
    }
    
    xhr.send(data);
});

// Toggle Status
function toggle_status(id, current) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/carousel_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.responseText == 1) {
            alert('success', 'Status updated!');
            get_carousel();
        } else {
            alert('error', 'Server Down!');
        }
    }
    
    xhr.send('toggle_status=' + id + '&current=' + current);
}

// Delete Carousel
function rem_carousel(id) {
    if(confirm("Are you sure you want to delete this carousel item?")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/carousel_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Carousel item deleted!');
                get_carousel();
            } else {
                alert('error', 'Server Down!');
            }
        }
        
        xhr.send('rem_carousel=' + id);
    }
}

// Initialize on page load
window.onload = function() {
    get_carousel();
}
</script>
</body>
</html>