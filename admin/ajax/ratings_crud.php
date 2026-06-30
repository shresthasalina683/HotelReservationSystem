<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Get all reviews
if(isset($_POST['get_reviews'])) {
    $q = "SELECT rr.*, uc.name as user_name, uc.email as user_email, uc.phone as user_phone,
          r.name as room_name
          FROM rating_review rr
          INNER JOIN user_cred uc ON rr.user_id = uc.id
          INNER JOIN rooms r ON rr.room_id = r.id
          ORDER BY rr.id DESC";
    
    $res = mysqli_query($con, $q);
    
    if(mysqli_num_rows($res) > 0) {
        $i = 1;
        while($row = mysqli_fetch_assoc($res)) {
            $seen_badge = ($row['seen'] == 0) ? 
                '<span class="badge bg-warning">Unseen</span>' : 
                '<span class="badge bg-success">Seen</span>';
            
            // Generate star rating
            $stars = '';
            for($s = 1; $s <= 5; $s++) {
                if($s <= $row['rating']) {
                    $stars .= '<i class="bi bi-star-fill text-warning"></i>';
                } else {
                    $stars .= '<i class="bi bi-star text-warning"></i>';
                }
            }
            
            $review_short = htmlspecialchars(substr($row['review'], 0, 50)) . (strlen($row['review']) > 50 ? '...' : '');
            
            echo <<<HTML
                <tr class='align-middle'>
                    <td>{$i}</td>
                    <td>{$row['user_name']}</td>
                    <td>{$row['room_name']}</td>
                    <td>{$stars}</td>
                    <td>{$review_short}</td>
                    <td>{$row['created_at']}</td>
                    <td>{$seen_badge}</td>
                    <td>
                        <button onclick='view_review({$row['id']})' class='btn btn-sm btn-primary'>
                            <i class='bi bi-eye'></i>
                        </button>
                        <button onclick='delete_review({$row['id']})' class='btn btn-sm btn-danger'>
                            <i class='bi bi-trash'></i>
                        </button>
                    </td>
                </tr>
            HTML;
            $i++;
        }
    } else {
        echo '<tr><td colspan="8" class="text-center">No reviews found</td></tr>';
    }
    exit;
}

// Get single review
if(isset($_POST['get_review'])) {
    $review_id = (int)$_POST['get_review'];
    
    $q = "SELECT rr.*, uc.name as user_name, uc.email as user_email, uc.phone as user_phone,
          r.name as room_name
          FROM rating_review rr
          INNER JOIN user_cred uc ON rr.user_id = uc.id
          INNER JOIN rooms r ON rr.room_id = r.id
          WHERE rr.id = ?";
    $values = [$review_id];
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        
        // Mark as seen
        $update_q = "UPDATE rating_review SET seen=1 WHERE id=?";
        update_data($update_q, $values, 'i');
        
        echo json_encode($row);
    } else {
        echo json_encode(['error' => 'Review not found']);
    }
    exit;
}

// Delete review
if(isset($_POST['delete_review'])) {
    $review_id = (int)$_POST['delete_review'];
    
    $q = "DELETE FROM rating_review WHERE id=?";
    $values = [$review_id];
    $res = delete_data($q, $values, 'i');
    
    echo $res > 0 ? '1' : '0';
    exit;
}

// Get reviews stats
if(isset($_POST['get_stats'])) {
    $q = "SELECT 
            COUNT(*) as total_reviews,
            AVG(rating) as avg_rating,
            COUNT(CASE WHEN rating = 5 THEN 1 END) as five_star,
            COUNT(CASE WHEN rating = 4 THEN 1 END) as four_star,
            COUNT(CASE WHEN rating = 3 THEN 1 END) as three_star,
            COUNT(CASE WHEN rating = 2 THEN 1 END) as two_star,
            COUNT(CASE WHEN rating = 1 THEN 1 END) as one_star,
            COUNT(CASE WHEN seen = 0 THEN 1 END) as unseen
          FROM rating_review";
    
    $res = mysqli_query($con, $q);
    $data = mysqli_fetch_assoc($res);
    echo json_encode($data);
    exit;
}
?>