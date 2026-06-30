<?php
require('../inc/db_config.php');
require('../inc/essentials.php');
adminLogin();

// Get all queries for the table
if(isset($_POST['get_queries'])) {
    $q = "SELECT * FROM user_queries ORDER BY sr_no DESC";
    $res = mysqli_query($con, $q);
    
    if(mysqli_num_rows($res) > 0) {
        $i = 1;
        while($row = mysqli_fetch_assoc($res)) {
            // Status badge
            if($row['seen'] == 0) {
                $seen_badge = '<span class="badge bg-warning">Unseen</span>';
            } else {
                $seen_badge = '<span class="badge bg-success">Seen</span>';
            }
            
            // Format date - FIXED: Check if time exists
            if(isset($row['date']) && $row['date'] != '') {
                // Check if the date string contains time (has colon)
                if(strpos($row['date'], ':') !== false) {
                    $date = date('d-m-Y H:i', strtotime($row['date']));
                } else {
                    $date = date('d-m-Y', strtotime($row['date']));
                }
            } else if(isset($row['created_at']) && $row['created_at'] != '') {
                if(strpos($row['created_at'], ':') !== false) {
                    $date = date('d-m-Y H:i', strtotime($row['created_at']));
                } else {
                    $date = date('d-m-Y', strtotime($row['created_at']));
                }
            } else {
                $date = 'N/A';
            }
            
            // Shorten message
            $message = '';
            if(isset($row['message'])) {
                $message = $row['message'];
                if(strlen($message) > 50) {
                    $message_preview = substr($message, 0, 50) . '...';
                } else {
                    $message_preview = $message;
                }
            } else {
                $message_preview = 'No message';
            }
            
            echo "<tr class='align-middle'>";
            echo "<td>$i</td>";
            echo "<td>" . $row['name'] . "</td>";
            echo "<td>" . $row['email'] . "</td>";
            echo "<td>" . (isset($row['subject']) ? $row['subject'] : 'N/A') . "</td>";
            echo "<td>$message_preview</td>";
            echo "<td>$date</td>";
            echo "<td>$seen_badge</td>";
            echo "<td>";
            echo "<button onclick='view_query(" . $row['sr_no'] . ")' class='btn btn-sm btn-primary shadow-none' title='View'>";
            echo "<i class='bi bi-eye'></i>";
            echo "</button> ";
            echo "<button onclick='mark_seen(" . $row['sr_no'] . ")' class='btn btn-sm btn-success shadow-none' title='Mark as Seen'";
            if($row['seen'] == 1) {
                echo " disabled";
            }
            echo ">";
            echo "<i class='bi bi-check2-circle'></i>";
            echo "</button> ";
            echo "<button onclick='rem_query(" . $row['sr_no'] . ")' class='btn btn-sm btn-danger shadow-none' title='Delete'>";
            echo "<i class='bi bi-trash'></i>";
            echo "</button>";
            echo "</td>";
            echo "</tr>";
            
            $i++;
        }
    } else {
        echo '<tr><td colspan="8" class="text-center">No queries found</td></tr>';
    }
    exit;
}

// Get single query for viewing
if(isset($_POST['get_query'])) {
    $frm_data = filter_data($_POST);
    $q = "SELECT * FROM user_queries WHERE sr_no=?";
    $values = array($frm_data['get_query']);
    $res = select_data($q, $values, 'i');
    
    if(mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        
        // Mark as seen when viewed
        $update_q = "UPDATE user_queries SET seen=1 WHERE sr_no=?";
        update_data($update_q, $values, 'i');
        
        // Format date for display - FIXED: Check if time exists
        if(isset($row['date']) && $row['date'] != '') {
            if(strpos($row['date'], ':') !== false) {
                $row['formatted_date'] = date('d-m-Y H:i:s', strtotime($row['date']));
            } else {
                $row['formatted_date'] = date('d-m-Y', strtotime($row['date']));
            }
        } else if(isset($row['created_at']) && $row['created_at'] != '') {
            if(strpos($row['created_at'], ':') !== false) {
                $row['formatted_date'] = date('d-m-Y H:i:s', strtotime($row['created_at']));
            } else {
                $row['formatted_date'] = date('d-m-Y', strtotime($row['created_at']));
            }
        } else {
            $row['formatted_date'] = 'N/A';
        }
        
        echo json_encode($row);
    } else {
        echo json_encode(array('error' => 'Query not found'));
    }
    exit;
}

// Mark single query as seen
if(isset($_POST['mark_seen'])) {
    $frm_data = filter_data($_POST);
    $q = "UPDATE user_queries SET seen=1 WHERE sr_no=?";
    $values = array($frm_data['mark_seen']);
    $res = update_data($q, $values, 'i');
    
    if($res > 0) {
        echo '1';
    } else {
        echo '0';
    }
    exit;
}

// Delete single query
if(isset($_POST['rem_query'])) {
    $frm_data = filter_data($_POST);
    $q = "DELETE FROM user_queries WHERE sr_no=?";
    $values = array($frm_data['rem_query']);
    $res = delete_data($q, $values, 'i');
    
    if($res > 0) {
        echo '1';
    } else {
        echo '0';
    }
    exit;
}

// Mark all as read
if(isset($_POST['mark_all_read'])) {
    $q = "UPDATE user_queries SET seen=1";
    $res = mysqli_query($con, $q);
    
    if($res && mysqli_affected_rows($con) > 0) {
        echo '1';
    } else {
        echo '0';
    }
    exit;
}

// Delete all read queries
if(isset($_POST['delete_all_read'])) {
    $q = "DELETE FROM user_queries WHERE seen=1";
    $res = mysqli_query($con, $q);
    
    if($res && mysqli_affected_rows($con) > 0) {
        echo '1';
    } else {
        echo '0';
    }
    exit;
}
?>