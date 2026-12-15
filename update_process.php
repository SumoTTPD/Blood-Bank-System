<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST['id'];
    $name = $_POST['Name'];
    $blood = $_POST['Blood_Group'];
    $phone = $_POST['Phone'];
    $address = $_POST['Address'];

    $sql = "UPDATE donor SET 
                Name='$name',
                Blood_Group='$blood',
                Phone='$phone',
                Address='$address'
            WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        header("Location: donor_list.php");
        exit();
    } else {
        die("Update failed: " . mysqli_error($conn));
    }

} else {
    die("Invalid request");
}