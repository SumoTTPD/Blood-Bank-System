<?php 
include "connect.php"; 
include "header.php"; 

$bg = $_GET['blood_group'] ?? ''; 
$addr = $_GET['address'] ?? '';

$sql = "SELECT * FROM donor WHERE 1=1";

if ($bg) {
    $sql .= " AND Blood_Group = '$bg'";
}

if ($addr) {
    $sql .= " AND Address LIKE '%$addr%'";
}

$res = mysqli_query($conn, $sql);
?>

<div class="container">
    <h2>Available Donors</h2>
    
    <form method="GET" class="search-bar">

    <select name="blood_group">
        <option value="">All Blood Groups</option>
        <option value="A+">A+</option>
        <option value="B+">B+</option>
        <option value="O+">O+</option>
        <option value="AB+">AB+</option>
        <option value="A-">A-</option>
        <option value="B-">B-</option>
        <option value="O-">O-</option>
        <option value="AB-">AB-</option>
    </select>

    <input type="text" name="address" placeholder="Search Address...">

    <div class="btn-group">
        <button type="submit" class="btn-search">Search</button>
        <a href="donor_list.php" class="btn-reset">Reset</a>
    </div>

</form>

    <div class="table-responsive">
        <table class="styled-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Blood Group</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>

            <tbody>
            <?php if(mysqli_num_rows($res) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['Name']) ?></td>
                    <td><?= htmlspecialchars($row['Blood_Group']) ?></td>
                    <td><?= htmlspecialchars($row['Phone']) ?></td>
                    <td><?= htmlspecialchars($row['Address']) ?></td>

                    <td>
                        <div class="action-tabs-table">

                            <!-- EDIT -->
                            <a href="update.php?id=<?= $row['id'] ?>" class="tab-btn edit">
                                <i class="fas fa-edit"></i> Edit
                            </a>

                            <!-- DELETE -->
                            <a href="delete.php?id=<?= $row['id'] ?>" 
                               class="tab-btn delete" 
                               onclick="return confirm('Delete this donor?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>

                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding:30px;">
                        No donors found.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include "footer.php"; ?>