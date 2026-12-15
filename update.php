<?php
include "connect.php";
include "header.php";

if (!isset($_GET['id'])) {
    die("No ID provided");
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM donor WHERE id='$id'");

if (!$result || mysqli_num_rows($result) == 0) {
    die("Donor not found");
}

$row = mysqli_fetch_assoc($result);
?>

<div class="container">
    <h2>Edit Donor</h2>

    <form method="POST" action="update_process.php">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Name</label>
        <input type="text" name="Name" value="<?= $row['Name'] ?>" required>

        <label>Blood Group</label>
        <input type="text" name="Blood_Group" value="<?= $row['Blood_Group'] ?>" required>

        <label>Phone</label>
        <input type="text" name="Phone" value="<?= $row['Phone'] ?>" required>

        <label>Address</label>
        <input type="text" name="Address" value="<?= $row['Address'] ?>" required>

        <button type="submit">Update</button>

    </form>
</div>

<?php include "footer.php"; ?>