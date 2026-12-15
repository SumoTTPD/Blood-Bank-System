<?php
include "connect.php";

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Changed 'request_id' to 'id' here as well
    $sql = "DELETE FROM requests WHERE id = $id";
    
    if(mysqli_query($conn, $sql)) {
        header("Location: request_list.php");
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>