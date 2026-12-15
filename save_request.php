<?php
include "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from the request form
    $patient_name = $_POST['patient_name'];
    $blood_group = $_POST['blood_group'];
    $units = $_POST['units'];
    $hospital = $_POST['hospital'];
    $contact = $_POST['contact'];

    // Insert into the 'requests' table
    $sql = "INSERT INTO requests (Patient_Name, Blood_Group, Units, Hospital, Contact) 
            VALUES ('$patient_name', '$blood_group', '$units', '$hospital', '$contact')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Blood Request Submitted Successfully!'); window.location='request_list.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>