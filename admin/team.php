<?php 
require('inc/essentials.php');
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Management Team</title>
    <?php require('inc/links.php'); ?>
    <style>
        .team-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">MANAGEMENT TEAM</h3>
            
            <!-- Add Team Member Button -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <h5 class="card-title m-0">Team Members</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-team">
                            <i class="bi bi-plus-square"></i> Add Member
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Team Members Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover border text-center">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Social Links</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="team-data">
                                <tr>
                                    <td colspan="7" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Team Member Modal -->
<div class="modal fade" id="add-team" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog">
        <form id="team_s_form" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Team Member</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Designation</label>
                        <input type="text" name="designation" class="form-control shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Profile Image</label>
                        <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control shadow-none" required>
                        <small class="text-muted">Max 2MB (JPG, PNG, WEBP)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Facebook Link</label>
                        <input type="url" name="facebook" class="form-control shadow-none" placeholder="https://facebook.com/username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Instagram Link</label>
                        <input type="url" name="instagram" class="form-control shadow-none" placeholder="https://instagram.com/username">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Twitter Link</label>
                        <input type="url" name="twitter" class="form-control shadow-none" placeholder="https://twitter.com/username">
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

<!-- Edit Team Member Modal -->
<div class="modal fade" id="edit-team" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog">
        <form id="team_e_form" enctype="multipart/form-data">
            <input type="hidden" name="team_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Team Member</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <img id="preview_img" src="" width="150px" height="150px" style="object-fit: cover; border-radius: 50%;" class="mb-3">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Designation</label>
                        <input type="text" name="designation" class="form-control shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Profile Image (Leave empty to keep current)</label>
                        <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control shadow-none">
                        <small class="text-muted">Max 2MB (JPG, PNG, WEBP)</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Facebook Link</label>
                        <input type="url" name="facebook" class="form-control shadow-none">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Instagram Link</label>
                        <input type="url" name="instagram" class="form-control shadow-none">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Twitter Link</label>
                        <input type="url" name="twitter" class="form-control shadow-none">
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
let team_s_form = document.getElementById('team_s_form');
let team_e_form = document.getElementById('team_e_form');

// Add team member
team_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_team();
});

function add_team() {
    let data = new FormData();
    data.append('name', team_s_form.elements['name'].value);
    data.append('designation', team_s_form.elements['designation'].value);
    data.append('image', team_s_form.elements['image'].files[0]);
    data.append('facebook', team_s_form.elements['facebook'].value);
    data.append('instagram', team_s_form.elements['instagram'].value);
    data.append('twitter', team_s_form.elements['twitter'].value);
    data.append('add_team', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    
    xhr.onload = function() {
        var myModal = document.getElementById('add-team');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        if(this.responseText == 'inv_img') {
            alert('error', 'Invalid image format! Only JPG, PNG and WEBP are allowed.');
        } else if(this.responseText == 'inv_size') {
            alert('error', 'Image size too large! Max 2MB allowed.');
        } else if(this.responseText == 'upd_failed') {
            alert('error', 'Image upload failed!');
        } else if(this.responseText == 1) {
            alert('success', 'Team member added successfully!');
            team_s_form.reset();
            get_team();
        } else {
            alert('error', 'Server Down!');
        }
    }
    
    xhr.send(data);
}

// Get team members
function get_team() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('team-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_team');
}

// Edit team member
function edit_team(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        let data = JSON.parse(this.responseText);
        
        team_e_form.elements['team_id'].value = data.id;
        team_e_form.elements['name'].value = data.name;
        team_e_form.elements['designation'].value = data.designation;
        team_e_form.elements['facebook'].value = data.facebook;
        team_e_form.elements['instagram'].value = data.instagram;
        team_e_form.elements['twitter'].value = data.twitter;
        
        document.getElementById('preview_img').src = data.image_path;
        
        var myModal = new bootstrap.Modal(document.getElementById('edit-team'));
        myModal.show();
    }
    
    xhr.send('get_team_member='+id);
}

// Update team member
team_e_form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let data = new FormData();
    data.append('team_id', team_e_form.elements['team_id'].value);
    data.append('name', team_e_form.elements['name'].value);
    data.append('designation', team_e_form.elements['designation'].value);
    data.append('image', team_e_form.elements['image'].files[0]);
    data.append('facebook', team_e_form.elements['facebook'].value);
    data.append('instagram', team_e_form.elements['instagram'].value);
    data.append('twitter', team_e_form.elements['twitter'].value);
    data.append('edit_team', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    
    xhr.onload = function() {
        var myModal = document.getElementById('edit-team');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        if(this.responseText == 'inv_img') {
            alert('error', 'Invalid image format! Only JPG, PNG and WEBP are allowed.');
        } else if(this.responseText == 'inv_size') {
            alert('error', 'Image size too large! Max 2MB allowed.');
        } else if(this.responseText == 'upd_failed') {
            alert('error', 'Image upload failed!');
        } else if(this.responseText == 1) {
            alert('success', 'Team member updated successfully!');
            get_team();
        } else if(this.responseText == 0) {
            alert('error', 'No changes made!');
        } else {
            alert('error', 'Server Down!');
        }
    }
    
    xhr.send(data);
});

// Toggle status
function toggle_status(id, val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.responseText == 1) {
            alert('success', 'Status updated!');
            get_team();
        } else {
            alert('error', 'Server Down!');
        }
    }
    
    xhr.send('toggle_status='+id+'&value='+val);
}

// Delete team member
function rem_team(id) {
    if(confirm("Are you sure you want to delete this team member?")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/team_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == 1) {
                alert('success', 'Team member deleted!');
                get_team();
            } else {
                alert('error', 'Server Down!');
            }
        }
        
        xhr.send('rem_team='+id);
    }
}

window.onload = function() {
    get_team();
}
</script>
</body>
</html>