<?php 
include "connect.php"; 
include "header.php"; 

// COUNT DATA
$donors = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM donor"));
$reqs   = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM requests"));

// STATUS LOGIC
$status = ($donors >= 6) ? "High" : "Low";
$sClass = ($donors >= 6) ? "status-high" : "status-low";
?>

<div class="container">
    <h2>Admin Dashboard</h2>

    <div class="admin-grid">

        <div class="card">
            <h3>🩸 Total Donors</h3>
            <div class="val"><?= $donors ?></div>
        </div>

        <div class="card">
            <h3>📨 Blood Requests</h3>
            <div class="val"><?= $reqs ?></div>
        </div>

        <div class="card">
            <h3>⚠️ Stock Status</h3>
            <div class="val <?= $sClass ?>"><?= $status ?></div>
        </div>

    </div>
</div>

<?php include "footer.php"; ?>