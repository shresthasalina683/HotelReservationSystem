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
    <title>Admin Panel - User Queries</title>
    <?php require('inc/links.php');?>
    <style>
        .query-modal-content {
            white-space: pre-line;
            max-height: 400px;
            overflow-y: auto;
        }
        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .status-unseen {
            background: #fff3cd;
            color: #856404;
        }
        .status-seen {
            background: #d4edda;
            color: #155724;
        }
        .btn-action {
            margin: 2px;
            padding: 5px 10px;
            font-size: 12px;
        }
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 250px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-light">

<?php require('inc/header.php');?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">USER QUERIES</h3>
            
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="text-end mb-4">
                        <button onclick="mark_all_read()" class="btn btn-dark rounded-pill shadow-none btn-sm me-2">
                            <i class="bi bi-check-all"></i> Mark all read
                        </button>
                        <button onclick="delete_all_read()" class="btn btn-danger rounded-pill shadow-none btn-sm">
                            <i class="bi bi-trash"></i> Delete all read
                        </button>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover border">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Message</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="queries-data">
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

<!-- View Query Modal -->
<div class="modal fade" id="view-query" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-envelope-paper me-2"></i>Query Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3 p-2 bg-light rounded">
                    <label class="fw-bold text-primary">Name:</label>
                    <p id="q_name" class="mb-0 ps-3"></p>
                </div>
                <div class="mb-3 p-2 bg-light rounded">
                    <label class="fw-bold text-primary">Email:</label>
                    <p id="q_email" class="mb-0 ps-3"></p>
                </div>
                <div class="mb-3 p-2 bg-light rounded">
                    <label class="fw-bold text-primary">Subject:</label>
                    <p id="q_subject" class="mb-0 ps-3"></p>
                </div>
                <div class="mb-3 p-2 bg-light rounded">
                    <label class="fw-bold text-primary">Message:</label>
                    <p id="q_message" class="mb-0 ps-3 query-modal-content"></p>
                </div>
                <div class="mb-3 p-2 bg-light rounded">
                    <label class="fw-bold text-primary">Date:</label>
                    <p id="q_date" class="mb-0 ps-3"></p>
                </div>
                <div class="mb-3 p-2 bg-light rounded">
                    <label class="fw-bold text-primary">Status:</label>
                    <p id="q_status" class="mb-0 ps-3"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary shadow-none" data-bs-dismiss="modal">CLOSE</button>
            </div>
        </div>
    </div>
</div>

<?php require('inc/scripts.php'); ?>

<script>
// Load queries on page load
document.addEventListener('DOMContentLoaded', function() {
    get_queries();
});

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
    alertDiv.style.position = 'fixed';
    alertDiv.style.top = '20px';
    alertDiv.style.right = '20px';
    alertDiv.style.zIndex = '9999';
    alertDiv.innerHTML = msg;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Get all queries
function get_queries() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/user_queries_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.responseText.trim() != '') {
            document.getElementById('queries-data').innerHTML = this.responseText;
        } else {
            document.getElementById('queries-data').innerHTML = '<tr><td colspan="8" class="text-center">No queries found</td></tr>';
        }
    }
    
    xhr.onerror = function() {
        document.getElementById('queries-data').innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error loading queries</td></tr>';
    }
    
    xhr.send('get_queries');
}

// View single query
function view_query(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/user_queries_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        try {
            let data = JSON.parse(this.responseText);
            
            document.getElementById('q_name').innerHTML = data.name || 'N/A';
            document.getElementById('q_email').innerHTML = data.email || 'N/A';
            document.getElementById('q_subject').innerHTML = data.subject || 'N/A';
            document.getElementById('q_message').innerHTML = data.message || 'N/A';
            document.getElementById('q_date').innerHTML = data.formatted_date || data.date || 'N/A';
            
            let status = data.seen == 1 ? 
                '<span class="badge bg-success">Seen</span>' : 
                '<span class="badge bg-warning">Unseen</span>';
            document.getElementById('q_status').innerHTML = status;
            
            let myModal = new bootstrap.Modal(document.getElementById('view-query'));
            myModal.show();
            
            // Refresh the table to update seen status
            get_queries();
            
        } catch(e) {
            alert('error', 'Error loading query details');
            console.log('Parse error:', this.responseText);
        }
    }
    
    xhr.onerror = function() {
        alert('error', 'Network error occurred');
    }
    
    xhr.send('get_query=' + id);
}

// Mark single query as seen
function mark_seen(id) {
    if(confirm('Mark this query as seen?')) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/user_queries_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Query marked as seen!');
                get_queries(); // Reload the table
            } else {
                alert('error', 'Failed to mark as seen. Response: ' + this.responseText);
            }
        }
        
        xhr.onerror = function() {
            alert('error', 'Network error occurred');
        }
        
        xhr.send('mark_seen=' + id);
    }
}

// Delete single query
function rem_query(id) {
    if(confirm("Are you sure you want to delete this query? This action cannot be undone.")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/user_queries_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'Query deleted successfully!');
                get_queries();
            } else {
                alert('error', 'Failed to delete query. Response: ' + this.responseText);
            }
        }
        
        xhr.onerror = function() {
            alert('error', 'Network error occurred');
        }
        
        xhr.send('rem_query=' + id);
    }
}

// Mark all queries as read
function mark_all_read() {
    if(confirm("Mark all queries as read?")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/user_queries_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'All queries marked as read!');
                get_queries();
            } else {
                alert('error', 'Failed to mark all as read');
            }
        }
        
        xhr.onerror = function() {
            alert('error', 'Network error occurred');
        }
        
        xhr.send('mark_all_read');
    }
}

// Delete all read queries
function delete_all_read() {
    if(confirm("Delete all read queries? This action cannot be undone.")) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/user_queries_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                alert('success', 'All read queries deleted!');
                get_queries();
            } else {
                alert('error', 'Failed to delete read queries');
            }
        }
        
        xhr.onerror = function() {
            alert('error', 'Network error occurred');
        }
        
        xhr.send('delete_all_read');
    }
}
</script>
    
</body>
</html>