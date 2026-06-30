<?php
// Prevent multiple inclusions
if (!defined('DB_CONFIG_LOADED')) {
    define('DB_CONFIG_LOADED', true);

    $hname = 'localhost';
    $uname = 'root';
    $pass = '';
    $db = 'website';

    $con = mysqli_connect($hname, $uname, $pass, $db);
    if (!$con) {
        die("Cannot connect to Database: " . mysqli_connect_error());
    }

    // FILTERATION FUNCTION
    function filter_data($data) {
        foreach ($data as $key => $value) {
            $data[$key] = trim($value);
            $data[$key] = stripslashes($value);
            $data[$key] = htmlspecialchars($value);
            $data[$key] = strip_tags($value);
        }
        return $data;
    }

    // SELECT FUNCTION
    function select_data($sql, $values, $datatypes) {
        $con = $GLOBALS['con'];
        if ($stmt = mysqli_prepare($con, $sql)) {
            mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
            if (mysqli_stmt_execute($stmt)) {
                $res = mysqli_stmt_get_result($stmt);
                mysqli_stmt_close($stmt);
                return $res;
            } else {
                mysqli_stmt_close($stmt);
                die("Query cannot be executed - Select");
            }
        } else {
            die("Query cannot be prepared - Select");
        }
    }

    function update_data($q, $values, $types) {
    $con = $GLOBALS['con'];
    
    if($stmt = mysqli_prepare($con, $q)) {
        if(!empty($values)) {
            mysqli_stmt_bind_param($stmt, $types, ...$values);
        }
        
        if(mysqli_stmt_execute($stmt)) {
            $affected_rows = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $affected_rows;
        } else {
            error_log("Update failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return 0;
        }
    } else {
        error_log("Prepare failed: " . mysqli_error($con));
        return 0;
    }
}
    // SELECT ALL FUNCTION
    function selectAll($table) {
        $con = $GLOBALS['con'];
        $sql = "SELECT * FROM $table";
        $res = mysqli_query($con, $sql);
        return $res;
    }

    // INSERT FUNCTION
    function insert_data($sql, $values, $datatypes) {
        $con = $GLOBALS['con'];
        if ($stmt = mysqli_prepare($con, $sql)) {
            mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
            if (mysqli_stmt_execute($stmt)) {
                $res = mysqli_stmt_affected_rows($stmt);
                mysqli_stmt_close($stmt);
                return $res;
            } else {
                mysqli_stmt_close($stmt);
                die("Query cannot be executed - Insert");
            }
        } else {
            die("Query cannot be prepared - Insert");
        }
    }

    // DELETE FUNCTION
    function delete_data($sql, $values, $datatypes) {
        $con = $GLOBALS['con'];
        if ($stmt = mysqli_prepare($con, $sql)) {
            mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
            if (mysqli_stmt_execute($stmt)) {
                $res = mysqli_stmt_affected_rows($stmt);
                mysqli_stmt_close($stmt);
                return $res;
            } else {
                mysqli_stmt_close($stmt);
                die("Query cannot be executed - Delete");
            }
        } else {
            die("Query cannot be prepared - Delete");
        }
    }

    // UPLOAD IMAGE FUNCTION
    function upload_image($image, $folder) {
        $valid_mime = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
        $img_mime = $image['type'];
        
        if (!in_array($img_mime, $valid_mime)) {
            return 'inv_img';
        } else if (($image['size'] / (1024 * 1024)) > 2) {
            return 'inv_size';
        } else {
            $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
            $rname = 'IMG_' . random_int(11111, 99999) . ".$ext";
            
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }
            
            if (move_uploaded_file($image['tmp_name'], $folder . $rname)) {
                return $rname;
            } else {
                return 'upd_failed';
            }
        }
    }
}
?>