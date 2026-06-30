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
    <title>Admin Panel - Ratings & Reviews</title>
    <?php require('inc/links.php'); ?>
    <style>
        :root {
            --teal: #2c3e50;
            --dark-teal: #1a252f;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: 0.3s;
            border-bottom: 3px solid transparent;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            border-bottom-color: var(--teal);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: var(--teal);
            line-height: 1.2;
        }
        .stat-label {
            color: #666;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .rating-distribution {
            margin-top: 20px;
            padding: 0 10px;
        }
        .rating-bar {
            display: flex;
            align-items: center;
            margin-bottom: 12px;
        }
        .rating-label {
            width: 70px;
            font-weight: 500;
        }
        .progress {
            flex: 1;
            height: 10px;
            margin: 0 15px;
            border-radius: 5px;
        }
        .rating-count {
            width: 50px;
            text-align: right;
            font-weight: 600;
            color: var(--teal);
        }
        .badge-custom {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .badge-seen {
            background: #d4edda;
            color: #155724;
        }
        .badge-unseen {
            background: #fff3cd;
            color: #856404;
        }
        .table th {
            background-color: var(--teal);
            color: white;
            font-weight: 500;
        }
        .btn-action {
            margin: 2px;
            padding: 5px 10px;
        }
        .star-rating i {
            font-size: 16px;
            margin-right: 2px;
        }
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-light">

<?php require('inc/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">
                <i class="bi bi-star me-2"></i>
                RATINGS & REVIEWS
            </h3>
            
            <!-- Stats Cards -->
            <div class="row mb-4" id="stats-container">
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-number" id="total-reviews">0</div>
                        <div class="stat-label">Total Reviews</div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-number" id="avg-rating">0.0</div>
                        <div class="stat-label">Average Rating</div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-number" id="five-star">0</div>
                        <div class="stat-label">5 Star Reviews</div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-number" id="unseen-reviews">0</div>
                        <div class="stat-label">Unseen Reviews</div>
                    </div>
                </div>
            </div>
            
            <!-- Rating Distribution -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-bar-chart me-2"></i>
                        Rating Distribution
                    </h5>
                    <div class="rating-distribution">
                        <div class="rating-bar">
                            <span class="rating-label">5 Star</span>
                            <div class="progress">
                                <div class="progress-bar bg-success" id="five-star-bar" style="width: 0%"></div>
                            </div>
                            <span class="rating-count" id="five-star-count">0</span>
                        </div>
                        <div class="rating-bar">
                            <span class="rating-label">4 Star</span>
                            <div class="progress">
                                <div class="progress-bar bg-info" id="four-star-bar" style="width: 0%"></div>
                            </div>
                            <span class="rating-count" id="four-star-count">0</span>
                        </div>
                        <div class="rating-bar">
                            <span class="rating-label">3 Star</span>
                            <div class="progress">
                                <div class="progress-bar bg-primary" id="three-star-bar" style="width: 0%"></div>
                            </div>
                            <span class="rating-count" id="three-star-count">0</span>
                        </div>
                        <div class="rating-bar">
                            <span class="rating-label">2 Star</span>
                            <div class="progress">
                                <div class="progress-bar bg-warning" id="two-star-bar" style="width: 0%"></div>
                            </div>
                            <span class="rating-count" id="two-star-count">0</span>
                        </div>
                        <div class="rating-bar">
                            <span class="rating-label">1 Star</span>
                            <div class="progress">
                                <div class="progress-bar bg-danger" id="one-star-bar" style="width: 0%"></div>
                            </div>
                            <span class="rating-count" id="one-star-count">0</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Reviews Table -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-list-ul me-2"></i>
                        All Reviews
                    </h5>
                    <div class="table-responsive">
                        <table class="table table-hover border text-center align-middle">
                            <thead>
                                <tr class="bg-dark text-light">
                                    <th>#</th>
                                    <th>User</th>
                                    <th>Room</th>
                                    <th>Rating</th>
                                    <th>Review</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="reviews-data">
                                <tr>
                                    <td colspan="8" class="text-center py-4">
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

<!-- View Review Modal -->
<div class="modal fade" id="view-review" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-star-fill me-2"></i>
                    Review Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <p class="mb-2">
                                <i class="bi bi-person-circle me-2"></i>
                                <strong>User:</strong> <span id="review-user" class="ms-2"></span>
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-envelope me-2"></i>
                                <strong>Email:</strong> <span id="review-email" class="ms-2"></span>
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-phone me-2"></i>
                                <strong>Phone:</strong> <span id="review-phone" class="ms-2"></span>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="p-3 bg-light rounded">
                            <p class="mb-2">
                                <i class="bi bi-door-open me-2"></i>
                                <strong>Room:</strong> <span id="review-room" class="ms-2"></span>
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-calendar me-2"></i>
                                <strong>Submitted:</strong> <span id="review-date" class="ms-2"></span>
                            </p>
                            <p class="mb-2">
                                <i class="bi bi-star me-2"></i>
                                <strong>Rating:</strong> <span id="review-rating" class="ms-2"></span>
                            </p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 bg-light rounded">
                            <p class="mb-2">
                                <i class="bi bi-chat-text me-2"></i>
                                <strong>Review:</strong>
                            </p>
                            <p id="review-text" class="p-3 bg-white rounded" style="min-height: 100px;"></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>CLOSE
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirm Delete</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this review?</p>
                <p class="text-danger mb-0"><small>This action cannot be undone.</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
            </div>
        </div>
    </div>
</div>

<?php require('inc/scripts.php'); ?>

<script>
// Global variable to store review ID for deletion
let deleteReviewId = null;

document.addEventListener('DOMContentLoaded', function() {
    get_reviews();
    get_stats();
});

// Custom alert function
function showAlert(type, message) {
    let bgColor = type === 'success' ? '#28a745' : '#dc3545';
    let alertDiv = document.createElement('div');
    alertDiv.className = 'custom-alert';
    alertDiv.style.backgroundColor = bgColor;
    alertDiv.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="bi bi-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-3 fs-4"></i>
            <div>${message}</div>
        </div>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}

// Get all reviews
function get_reviews() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/ratings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        if(this.responseText.trim() != '') {
            document.getElementById('reviews-data').innerHTML = this.responseText;
        } else {
            document.getElementById('reviews-data').innerHTML = '<tr><td colspan="8" class="text-center py-4">No reviews found</td></tr>';
        }
    }
    
    xhr.onerror = function() {
        document.getElementById('reviews-data').innerHTML = '<tr><td colspan="8" class="text-center text-danger py-4">Error loading reviews</td></tr>';
    }
    
    xhr.send('get_reviews');
}

// Get statistics
function get_stats() {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/ratings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        try {
            let data = JSON.parse(this.responseText);
            
            document.getElementById('total-reviews').innerHTML = data.total_reviews || 0;
            document.getElementById('avg-rating').innerHTML = (parseFloat(data.avg_rating) || 0).toFixed(1);
            document.getElementById('five-star').innerHTML = data.five_star || 0;
            document.getElementById('unseen-reviews').innerHTML = data.unseen || 0;
            
            // Update distribution bars
            let total = data.total_reviews || 1;
            
            document.getElementById('five-star-count').innerHTML = data.five_star || 0;
            document.getElementById('five-star-bar').style.width = ((data.five_star || 0) / total * 100) + '%';
            
            document.getElementById('four-star-count').innerHTML = data.four_star || 0;
            document.getElementById('four-star-bar').style.width = ((data.four_star || 0) / total * 100) + '%';
            
            document.getElementById('three-star-count').innerHTML = data.three_star || 0;
            document.getElementById('three-star-bar').style.width = ((data.three_star || 0) / total * 100) + '%';
            
            document.getElementById('two-star-count').innerHTML = data.two_star || 0;
            document.getElementById('two-star-bar').style.width = ((data.two_star || 0) / total * 100) + '%';
            
            document.getElementById('one-star-count').innerHTML = data.one_star || 0;
            document.getElementById('one-star-bar').style.width = ((data.one_star || 0) / total * 100) + '%';
            
        } catch(e) {
            console.error('Error parsing stats:', e);
        }
    }
    
    xhr.send('get_stats');
}

// View review details
function view_review(id) {
    let xhr = new XMLHttpRequest();
    xhr.open("POST", "ajax/ratings_crud.php", true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    
    xhr.onload = function() {
        try {
            let data = JSON.parse(this.responseText);
            
            document.getElementById('review-user').innerHTML = data.user_name || 'N/A';
            document.getElementById('review-email').innerHTML = data.user_email || 'N/A';
            document.getElementById('review-phone').innerHTML = data.user_phone || 'N/A';
            document.getElementById('review-room').innerHTML = data.room_name || 'N/A';
            document.getElementById('review-date').innerHTML = data.created_at || 'N/A';
            
            // Generate stars
            let stars = '';
            for(let i = 1; i <= 5; i++) {
                if(i <= data.rating) {
                    stars += '<i class="bi bi-star-fill text-warning"></i>';
                } else {
                    stars += '<i class="bi bi-star text-warning"></i>';
                }
            }
            document.getElementById('review-rating').innerHTML = stars + ' (' + data.rating + '/5)';
            
            document.getElementById('review-text').innerHTML = data.review || 'No review text';
            
            // Show modal
            let modal = new bootstrap.Modal(document.getElementById('view-review'));
            modal.show();
            
            // Refresh reviews to update seen status
            get_reviews();
            get_stats();
            
        } catch(e) {
            showAlert('error', 'Error loading review details');
            console.error('Error:', e);
        }
    }
    
    xhr.onerror = function() {
        showAlert('error', 'Network error occurred');
    }
    
    xhr.send('get_review=' + id);
}

// Delete review
function delete_review(id) {
    deleteReviewId = id;
    let modal = new bootstrap.Modal(document.getElementById('deleteModal'));
    modal.show();
}

// Confirm delete
document.getElementById('confirmDelete').addEventListener('click', function() {
    if(deleteReviewId) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/ratings_crud.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        
        xhr.onload = function() {
            if(this.responseText == '1') {
                showAlert('success', 'Review deleted successfully!');
                get_reviews();
                get_stats();
            } else {
                showAlert('error', 'Failed to delete review');
            }
            
            // Close modal
            let modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            deleteReviewId = null;
        }
        
        xhr.onerror = function() {
            showAlert('error', 'Network error occurred');
            let modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
            modal.hide();
            deleteReviewId = null;
        }
        
        xhr.send('delete_review=' + deleteReviewId);
    }
});

// Auto-refresh stats every 30 seconds
setInterval(get_stats, 30000);
</script>
</body>
</html>