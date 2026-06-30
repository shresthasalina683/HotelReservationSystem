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
    <title>Admin Panel - Settings</title>
    <?php require('inc/links.php'); ?>
    <style>
        .team-img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
        .custom-alert {
            position: fixed;
            top: 80px;
            right: 25px;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">SETTINGS</h3>

            <!-- General Settings Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">General Settings</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#general-s">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                    </div>
                    <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                    <p class="card-text" id="site_title"></p>
                    <h6 class="card-subtitle mb-1 fw-bold">About us</h6>
                    <p class="card-text" id="site_about"></p>
                </div>
            </div>

            <!-- Shutdown Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">Shutdown Website</h5>
                        <div class="form-check form-switch">
                            <input onchange="upd_shutdown(this.value)" class="form-check-input" type="checkbox" id="shutdown-toggle">
                        </div>
                    </div>
                    <p class="card-text">
                        No customers will be allowed to book hotel room, when shutdown mode is turned on.
                    </p>
                </div>
            </div>

            <!-- Contact Details Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">Contact Settings</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#contacts-s">
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                    </div>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="fw-bold">Address</h6>
                                <p class="card-text" id="address"></p>
                            </div>
                            <div class="mb-3">
                                <h6 class="fw-bold">Google Map</h6>
                                <p class="card-text" id="gmap"></p>
                            </div>
                            <div class="mb-3">
                                <h6 class="fw-bold">Phone Numbers</h6>
                                <p class="card-text mb-1"><i class="bi bi-telephone-fill me-1"></i> <span id="pn1"></span></p>
                                <p class="card-text"><i class="bi bi-telephone-fill me-1"></i> <span id="pn2"></span></p>
                            </div>
                            <div class="mb-3">
                                <h6 class="fw-bold">Email</h6>
                                <p class="card-text" id="email"></p>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <h6 class="fw-bold">Social Links</h6>
                                <p class="card-text mb-1"><i class="bi bi-facebook me-1"></i> <span id="fb"></span></p>
                                <p class="card-text mb-1"><i class="bi bi-instagram me-1"></i> <span id="insta"></span></p>
                                <p class="card-text"><i class="bi bi-twitter me-1"></i> <span id="tw"></span></p>
                            </div>
                            <div class="mb-3">
                                <h6 class="fw-bold">Map Iframe</h6>
                                <iframe id="iframe" class="border p-2 w-100" style="height: 200px;" loading="lazy"></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management Team Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">Management Team</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-team">
                            <i class="bi bi-plus-square"></i> Add Member
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover border text-center">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="team-data">
                                <tr>
                                    <td colspan="4" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- General Settings Modal -->
<div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog">
        <form id="general_s_form">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">General Settings</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Site Title</label>
                        <input type="text" name="site_title" id="site_title_inp" class="form-control shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">About us</label>
                        <textarea name="site_about" id="site_about_inp" class="form-control shadow-none" rows="6" required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Contact Settings Modal -->
<div class="modal fade" id="contacts-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="contacts_s_form">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Contact Settings</h5>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Address</label>
                                <input type="text" name="address" id="address_inp" class="form-control shadow-none" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Google Map Link</label>
                                <input type="text" name="gmap" id="gmap_inp" class="form-control shadow-none" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone Number 1</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="text" name="pn1" id="pn1_inp" class="form-control shadow-none" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Phone Number 2</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone-fill"></i></span>
                                    <input type="text" name="pn2" id="pn2_inp" class="form-control shadow-none">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" id="email_inp" class="form-control shadow-none" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Facebook Link</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-facebook"></i></span>
                                    <input type="url" name="fb" id="fb_inp" class="form-control shadow-none">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Instagram Link</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-instagram"></i></span>
                                    <input type="url" name="insta" id="insta_inp" class="form-control shadow-none">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Twitter Link</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-twitter"></i></span>
                                    <input type="url" name="tw" id="tw_inp" class="form-control shadow-none">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Iframe Source</label>
                                <textarea name="iframe" id="iframe_inp" class="form-control shadow-none" rows="3" required></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                </div>
            </div>
        </form>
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
                        <label class="form-label fw-bold">Picture</label>
                        <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control shadow-none" required>
                        <small class="text-muted">Max 2MB (JPG, PNG, WEBP)</small>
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
                        <img id="preview_img" src="../images/default-user.jpg" width="100px" height="100px" style="object-fit: cover; border-radius: 5px;" class="mb-3 border">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control shadow-none" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Picture (Leave empty to keep current)</label>
                        <input type="file" name="image" accept=".jpg,.png,.webp,.jpeg" class="form-control shadow-none">
                        <small class="text-muted">Max 2MB (JPG, PNG, WEBP)</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require('inc/scripts.php'); ?>

<script>
let general_data, contacts_data;

let general_s_form = document.getElementById('general_s_form');
let site_title_inp = document.getElementById('site_title_inp');
let site_about_inp = document.getElementById('site_about_inp');

let contacts_s_form = document.getElementById('contacts_s_form');

// Team management variables
let team_s_form = document.getElementById('team_s_form');
let team_e_form = document.getElementById('team_e_form');

// General Settings Functions
function get_general() {
    let site_title = document.getElementById('site_title');
    let site_about = document.getElementById('site_about');
    let shutdown_toggle = document.getElementById('shutdown-toggle');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/settings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        general_data = JSON.parse(this.responseText);
        
        site_title.innerText = general_data.site_title;
        site_about.innerText = general_data.site_about;
        
        site_title_inp.value = general_data.site_title;
        site_about_inp.value = general_data.site_about;

        if(general_data.shutdown == 0) {
            shutdown_toggle.checked = false;
            shutdown_toggle.value = 0;
        } else {
            shutdown_toggle.checked = true;
            shutdown_toggle.value = 1;
        }
    }
    
    xhr.send('get_general');
}

general_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    upd_general(site_title_inp.value, site_about_inp.value);
});

function upd_general(site_title_val, site_about_val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/settings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        var myModal = document.getElementById('general-s');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();

        if(this.responseText == 1) {
            alert('success', 'Changes saved!');
            get_general();
        } else {
            alert('error', 'No changes made!');
        }
    }

    xhr.send('site_title=' + site_title_val + '&site_about=' + site_about_val + '&upd_general');
}

function upd_shutdown(val) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/settings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        if(this.responseText == 1) {
            if(general_data.shutdown == 0) {
                alert('success', 'Site has been shutdown!');
            } else {
                alert('success', 'Shutdown mode off!');
            }
            get_general();
        }
    }

    xhr.send('upd_shutdown=' + val);
}

// Contact Settings Functions
function get_contacts() {
    let contacts_p_id = ['address', 'gmap', 'pn1', 'pn2', 'email', 'fb', 'insta', 'tw'];
    let iframe = document.getElementById('iframe');

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/settings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        console.log('Raw response:', this.responseText); // Debug log
        
        try {
            contacts_data = JSON.parse(this.responseText);
            console.log('Parsed data:', contacts_data); // Debug log
            
            if(contacts_data && Object.keys(contacts_data).length > 0) {
                // Update display fields
                for(let i = 0; i < contacts_p_id.length; i++) {
                    let element = document.getElementById(contacts_p_id[i]);
                    if(element) {
                        element.innerText = contacts_data[contacts_p_id[i]] || 'Not set';
                    }
                }
                
                // Update iframe
                if(iframe && contacts_data.iframe) {
                    iframe.src = contacts_data.iframe;
                }
                
                // Fill modal inputs
                document.getElementById('address_inp').value = contacts_data.address || '';
                document.getElementById('gmap_inp').value = contacts_data.gmap || '';
                document.getElementById('pn1_inp').value = contacts_data.pn1 || '';
                document.getElementById('pn2_inp').value = contacts_data.pn2 || '';
                document.getElementById('email_inp').value = contacts_data.email || '';
                document.getElementById('fb_inp').value = contacts_data.fb || '';
                document.getElementById('insta_inp').value = contacts_data.insta || '';
                document.getElementById('tw_inp').value = contacts_data.tw || '';
                document.getElementById('iframe_inp').value = contacts_data.iframe || '';
            } else {
                console.log('No data received');
                // Set default empty values
                for(let i = 0; i < contacts_p_id.length; i++) {
                    let element = document.getElementById(contacts_p_id[i]);
                    if(element) element.innerText = 'Not set';
                }
            }
        } catch(e) {
            console.error('Error parsing JSON:', e);
            console.log('Response text:', this.responseText);
            alert('error', 'Error loading contact data');
        }
    }
    
    xhr.onerror = function() {
        console.error('Network error');
        alert('error', 'Network error - could not fetch contacts');
    }
    
    xhr.send('get_contacts');
}

contacts_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    upd_contacts();
});

function upd_contacts() {
    let data_str = "address=" + document.getElementById('address_inp').value +
                   "&gmap=" + document.getElementById('gmap_inp').value +
                   "&pn1=" + document.getElementById('pn1_inp').value +
                   "&pn2=" + document.getElementById('pn2_inp').value +
                   "&email=" + document.getElementById('email_inp').value +
                   "&fb=" + document.getElementById('fb_inp').value +
                   "&insta=" + document.getElementById('insta_inp').value +
                   "&tw=" + document.getElementById('tw_inp').value +
                   "&iframe=" + document.getElementById('iframe_inp').value +
                   "&upd_contacts";

    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/settings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

    xhr.onload = function() {
        var myModal = document.getElementById('contacts-s');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        if(this.responseText == 1) {
            alert('success', 'Changes saved!');
            get_contacts();
        } else {
            alert('error', 'No changes made!');
        }
    }
    xhr.send(data_str);
}

// Team Management Functions
team_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_team();
});

function add_team() {
    let data = new FormData();
    data.append('name', team_s_form.elements['name'].value);
    data.append('image', team_s_form.elements['image'].files[0]);
    data.append('add_team', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    
    xhr.onload = function() {
        var myModal = document.getElementById('add-team');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        let response = this.responseText.trim();
        
        if(response == '1') {
            alert('success', 'Team member added successfully!');
            team_s_form.reset();
            get_team();
        } else if(response == 'inv_img') {
            alert('error', 'Invalid image format! Only JPG, PNG and WEBP are allowed.');
        } else if(response == 'inv_size') {
            alert('error', 'Image size too large! Max 2MB allowed.');
        } else if(response == 'upd_failed') {
            alert('error', 'Image upload failed! Check folder permissions.');
        } else if(response == 'no_file') {
            alert('error', 'Please select an image file.');
        } else {
            alert('error', 'Server Error: ' + response);
        }
    }
    
    xhr.onerror = function() {
        alert('error', 'Network error! Could not connect to server.');
    }
    
    xhr.send(data);
}

function get_team() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('team-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_team');
}

function edit_team(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        try {
            let data = JSON.parse(this.responseText);
            
            if(data.error) {
                alert('error', data.error);
                return;
            }
            
            team_e_form.elements['team_id'].value = data.sr_no;
            team_e_form.elements['name'].value = data.name;
            
            let preview = document.getElementById('preview_img');
            if(preview) {
                preview.src = data.image_path + '?t=' + new Date().getTime();
            }
            
            var myModal = new bootstrap.Modal(document.getElementById('edit-team'));
            myModal.show();
        } catch(e) {
            alert('error', 'Invalid server response');
            console.log('Edit error:', this.responseText);
        }
    }
    
    xhr.onerror = function() {
        alert('error', 'Network error');
    }
    
    xhr.send('get_team_member=' + id);
}

team_e_form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    let data = new FormData();
    data.append('team_id', team_e_form.elements['team_id'].value);
    data.append('name', team_e_form.elements['name'].value);
    data.append('image', team_e_form.elements['image'].files[0]);
    data.append('edit_team', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/team_crud.php", true);
    
    xhr.onload = function() {
        var myModal = document.getElementById('edit-team');
        var modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        let response = this.responseText.trim();
        
        if(response == '1') {
            alert('success', 'Team member updated successfully!');
            team_e_form.reset();
            get_team();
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

function rem_team(id) {
    if(confirm("Are you sure you want to delete this team member?")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/team_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Team member deleted!');
                get_team();
            } else {
                alert('error', 'Server Down!');
            }
        }
        
        xhr.send('rem_team=' + id);
    }
}

// Initialize on page load
window.onload = function() {
    get_general();
    get_contacts();
    get_team();
}
</script>
</body>
</html>