<?php 
include "connect.php"; 
include "header.php"; 

$res = mysqli_query($conn, "SELECT * FROM requests"); 
?>

<div class="container">
    <h2>Active Blood Requests</h2>
    
    <table class="styled-table">
        <thead>
            <tr>
                <th>Patient</th>
                <th>Blood Group</th>
                <th>Units</th>
                <th>Hospital</th>
                <th>Contact</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>

        <tbody>
        <?php while($row = mysqli_fetch_assoc($res)): ?>
            <tr>
                <td><?= htmlspecialchars($row['patient_name']) ?></td>
                <td><?= htmlspecialchars($row['blood_group']) ?></td>
                <td><?= htmlspecialchars($row['units']) ?></td>
                <td><?= htmlspecialchars($row['hospital']) ?></td>
                <td><?= htmlspecialchars($row['contact']) ?></td>

                <td style="text-align:center;">
                    <div class="action-tabs-table">

                        <!-- EDIT -->
                        <a href="update.php?id=<?= $row['id'] ?>" class="tab-btn edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <!-- DELETE -->
                        <a href="delete.php?id=<?= $row['id'] ?>" 
                           class="tab-btn delete" 
                           onclick="return confirm('Confirm delete?')">
                            <i class="fas fa-trash"></i> Delete
                        </a>

                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include "footer.php"; ?>