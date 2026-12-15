<?php
include "connect.php";
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM donor WHERE Donor_ID = $id");
header("Location: donor_list.php");
?>