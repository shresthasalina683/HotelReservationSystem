<?php 
require('inc/essentials.php');
require('inc/db_config.php');
adminLogin();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Rooms</title>
    <?php require('inc/links.php'); ?>
    <style>
        .custom-alert {
            position: fixed;
            top: 80px;
            right: 25px;
            z-index: 9999;
        }
    </style>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">ROOMS</h3>
            
            <!-- Add Room Button -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0">All Rooms</h5>
                        <button type="button" class="btn btn-dark btn-sm" data-bs-toggle="modal" data-bs-target="#add-room">
                            <i class="bi bi-plus-circle"></i> Add Room
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Rooms Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover border text-center" style="min-width: 1300px;">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th scope="col">#</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Featured</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody id="rooms-data">
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Room Modal -->
<div class="modal fade" id="add-room" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="add_room_form">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price per Night</label>
                            <input type="number" name="price" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Adult Capacity</label>
                            <input type="number" name="adult_limit" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Child Capacity</label>
                            <input type="number" name="child_limit" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity (Number of Rooms)</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area (sq ft)</label>
                            <input type="number" name="area" class="form-control" min="0" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="featured" class="form-check-input" id="featured">
                                <label class="form-check-label" for="featured">Mark as Featured</label>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Room Images</label>
                            <input type="file" name="images[]" class="form-control" accept=".jpg,.jpeg,.png,.webp" multiple>
                            <small class="text-muted">Max 2MB per image. You can select multiple images.</small>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Add Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Room Modal -->
<div class="modal fade" id="edit-room" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Room</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit_room_form">
                    <input type="hidden" name="room_id">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Room Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price per Night</label>
                            <input type="number" name="price" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Adult Capacity</label>
                            <input type="number" name="adult_limit" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Child Capacity</label>
                            <input type="number" name="child_limit" class="form-control" min="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Quantity (Number of Rooms)</label>
                            <input type="number" name="quantity" class="form-control" min="1" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Area (sq ft)</label>
                            <input type="number" name="area" class="form-control" min="0" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="featured" class="form-check-input" id="edit_featured">
                                <label class="form-check-label" for="edit_featured">Mark as Featured</label>
                            </div>
                        </div>
                    </div>
                    <div class="text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-dark">Update Room</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require('inc/scripts.php'); ?>

<script>
let add_room_form = document.getElementById('add_room_form');
let edit_room_form = document.getElementById('edit_room_form');

// Load rooms on page load
function load_rooms() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('rooms-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_rooms');
}

// Add room
add_room_form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let data = new FormData();
    data.append('name', add_room_form.elements['name'].value);
    data.append('price', add_room_form.elements['price'].value);
    data.append('adult_limit', add_room_form.elements['adult_limit'].value);
    data.append('child_limit', add_room_form.elements['child_limit'].value);
    data.append('quantity', add_room_form.elements['quantity'].value);
    data.append('area', add_room_form.elements['area'].value);
    data.append('description', add_room_form.elements['description'].value);
    data.append('featured', add_room_form.elements['featured'].checked ? 1 : 0);
    data.append('add_room', '');
    
    // Handle multiple images
    let images = add_room_form.elements['images[]'].files;
    for(let i = 0; i < images.length; i++) {
        data.append('uploaded_images[]', images[i]);
    }
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    
    xhr.onload = function() {
        let response = this.responseText.trim();
        if(response == '1') {
            alert('success', 'Room added successfully!');
            add_room_form.reset();
            load_rooms();
            
            // Close modal
            let modal = bootstrap.Modal.getInstance(document.getElementById('add-room'));
            modal.hide();
        } else {
            alert('error', 'Failed to add room: ' + response);
        }
    }
    
    xhr.send(data);
});

// Edit room
function edit_room(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        let data = JSON.parse(this.responseText);
        
        edit_room_form.elements['room_id'].value = data.id;
        edit_room_form.elements['name'].value = data.name;
        edit_room_form.elements['price'].value = data.price;
        edit_room_form.elements['adult_limit'].value = data.adult_limit;
        edit_room_form.elements['child_limit'].value = data.child_limit;
        edit_room_form.elements['quantity'].value = data.quantity;
        edit_room_form.elements['area'].value = data.area;
        edit_room_form.elements['description'].value = data.description;
        edit_room_form.elements['featured'].checked = data.featured == 1;
        
        // Show modal
        let modal = new bootstrap.Modal(document.getElementById('edit-room'));
        modal.show();
    }
    
    xhr.send('get_room=' + id);
}

// Update room
edit_room_form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let data = new FormData();
    data.append('room_id', edit_room_form.elements['room_id'].value);
    data.append('name', edit_room_form.elements['name'].value);
    data.append('price', edit_room_form.elements['price'].value);
    data.append('adult_limit', edit_room_form.elements['adult_limit'].value);
    data.append('child_limit', edit_room_form.elements['child_limit'].value);
    data.append('quantity', edit_room_form.elements['quantity'].value);
    data.append('area', edit_room_form.elements['area'].value);
    data.append('description', edit_room_form.elements['description'].value);
    data.append('featured', edit_room_form.elements['featured'].checked ? 1 : 0);
    data.append('edit_room', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    
    xhr.onload = function() {
        let response = this.responseText.trim();
        if(response == '1') {
            alert('success', 'Room updated successfully!');
            load_rooms();
            
            // Close modal
            let modal = bootstrap.Modal.getInstance(document.getElementById('edit-room'));
            modal.hide();
        } else {
            alert('error', 'Failed to update room');
        }
    }
    
    xhr.send(data);
});

// Delete room
function delete_room(id) {
    if(confirm('Are you sure you want to delete this room?')) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/rooms_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Room deleted successfully!');
                load_rooms();
            } else {
                alert('error', 'Failed to delete room');
            }
        }
        
        xhr.send('delete_room=' + id);
    }
}

// Toggle featured - FIXED VERSION
function toggle_featured(id, current) {
    // Show loading state
    let btn = event.target;
    let originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    btn.disabled = true;
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/rooms_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        // Reset button
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        
        if(this.responseText.trim() == '1') {
            alert('success', 'Featured status updated!');
            load_rooms(); // Reload the table
        } else {
            alert('error', 'Failed to update featured status. Response: ' + this.responseText);
            console.log('Error response:', this.responseText);
        }
    }
    
    xhr.onerror = function() {
        btn.innerHTML = originalHtml;
        btn.disabled = false;
        alert('error', 'Network error occurred');
    }
    
    xhr.send('toggle_featured=' + id + '&current=' + current);
}

// Custom alert function
function alert(type, msg) {
    let bgColor = type === 'success' ? '#28a745' : '#dc3545';
    let alertDiv = document.createElement('div');
    alertDiv.className = 'custom-alert';
    alertDiv.style.backgroundColor = bgColor;
    alertDiv.style.color = 'white';
    alertDiv.style.padding = '15px 20px';
    alertDiv.style.borderRadius = '5px';
    alertDiv.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
    alertDiv.innerHTML = msg;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Load rooms on page load
window.onload = function() {
    load_rooms();
}
</script>
</body>
</html>