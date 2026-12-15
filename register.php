<?php include "header.php"; ?>
<div class="container">
    <h2>Donor Registration</h2>
    <form action="save_donor.php" method="POST" class="styled-form">
        <div class="form-group"><label>Full Name</label><input type="text" name="name" required></div>
        <div class="form-group"><label>Age</label><input type="number" name="age" required></div>
        <div class="form-group"><label>Blood Group</label>
            <select name="blood_group" required>
                <option value="A+">A+</option><option value="B+">B+</option>
                <option value="O+">O+</option><option value="AB+">AB+</option>
                <option value="O-">O-</option><option value="AB-">AB-</option>
                <option value="A-">A-</option><option value="B-">B-</option>
            </select>
        </div>
        <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
        <div class="form-group"><label>Address</label><input type="text" name="address" required></div>
        <button type="submit" class="btn-submit">Register Donor</button>
    </form>
</div>
<?php include "footer.php"; ?>