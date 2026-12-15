<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from the form
    $name = $_POST['name'];
    $age = $_POST['age'];
    $blood_group = $_POST['blood_group'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    // Insert into the database
    $sql = "INSERT INTO donor (Name, Age, Blood_Group, Phone, Address) 
            VALUES ('$name', '$age', '$blood_group', '$phone', '$address')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Donor Registered Successfully!'); window.location='donor_list.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>