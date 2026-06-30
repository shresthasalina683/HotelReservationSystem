<?php 
require('inc/essentials.php');
adminLogin();   
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Features & Facilities</title>
    <?php require('inc/links.php'); ?>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">FEATURES & FACILITIES</h3>
            
            <!-- Features Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">Features</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-feature">
                            <i class="bi bi-plus-square"></i> Add
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover border">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Icon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="features-data">
                                <tr>
                                    <td colspan="4" class="text-center">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Facilities Section -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">Facilities</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-facility">
                            <i class="bi bi-plus-square"></i> Add
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover border">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Icon</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="facilities-data">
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

<!-- Add Feature Modal -->
<div class="modal fade" id="add-feature" tabindex="-1">
    <div class="modal-dialog">
        <form id="feature_s_form">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Feature</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Icon Class</label>
                        <input type="text" name="icon" class="form-control" placeholder="e.g., bi-wifi" required>
                        <small class="text-muted">Use Bootstrap Icons classes</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white">ADD</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Add Facility Modal -->
<div class="modal fade" id="add-facility" tabindex="-1">
    <div class="modal-dialog">
        <form id="facility_s_form">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Facility</h5>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Icon Class</label>
                        <input type="text" name="icon" class="form-control" placeholder="e.g., bi-wifi" required>
                        <small class="text-muted">Use Bootstrap Icons classes</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">CANCEL</button>
                    <button type="submit" class="btn custom-bg text-white">ADD</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require('inc/scripts.php'); ?>

<script>
// Features functions
let feature_s_form = document.getElementById('feature_s_form');

feature_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_feature();
});

function add_feature() {
    let data = new FormData();
    data.append('name', feature_s_form.elements['name'].value);
    data.append('icon', feature_s_form.elements['icon'].value);
    data.append('add_feature', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/features_crud.php", true);
    
    xhr.onload = function() {
        let myModal = document.getElementById('add-feature');
        let modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        if(this.responseText == '1') {
            alert('success', 'Feature added!');
            feature_s_form.reset();
            get_features();
        } else {
            alert('error', 'Failed to add feature');
        }
    }
    
    xhr.send(data);
}

function get_features() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/features_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('features-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_features');
}

function rem_feature(id) {
    if(confirm('Delete this feature?')) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/features_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Feature deleted!');
                get_features();
            } else if(this.responseText == 'room_used') {
                alert('error', 'Feature is used in rooms!');
            } else {
                alert('error', 'Delete failed');
            }
        }
        
        xhr.send('rem_feature=' + id);
    }
}

// Facilities functions
let facility_s_form = document.getElementById('facility_s_form');

facility_s_form.addEventListener('submit', function(e) {
    e.preventDefault();
    add_facility();
});

function add_facility() {
    let data = new FormData();
    data.append('name', facility_s_form.elements['name'].value);
    data.append('icon', facility_s_form.elements['icon'].value);
    data.append('add_facility', '');
    
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/facilities_crud.php", true);
    
    xhr.onload = function() {
        let myModal = document.getElementById('add-facility');
        let modal = bootstrap.Modal.getInstance(myModal);
        modal.hide();
        
        if(this.responseText == '1') {
            alert('success', 'Facility added!');
            facility_s_form.reset();
            get_facilities();
        } else {
            alert('error', 'Failed to add facility');
        }
    }
    
    xhr.send(data);
}

function get_facilities() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/facilities_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        document.getElementById('facilities-data').innerHTML = this.responseText;
    }
    
    xhr.send('get_facilities');
}

function rem_facility(id) {
    if(confirm('Delete this facility?')) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/facilities_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Facility deleted!');
                get_facilities();
            } else if(this.responseText == 'room_used') {
                alert('error', 'Facility is used in rooms!');
            } else {
                alert('error', 'Delete failed');
            }
        }
        
        xhr.send('rem_facility=' + id);
    }
}

// Load data on page load
window.onload = function() {
    get_features();
    get_facilities();
}
</script>
</body>
</html>