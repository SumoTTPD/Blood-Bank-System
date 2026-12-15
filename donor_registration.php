<?php 
include "header.php"; 
?>

<div class="form-container">
    <h2>Donor Registration</h2>
    <form action="save_donor.php" method="POST" class="styled-form">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter Full Name" required>
        </div>

        <div class="input-group">
            <label>Age</label>
            <input type="number" name="age" placeholder="Enter Age" required>
        </div>

        <div class="input-group">
            <label>Blood Group</label>
            <select name="blood_group" required>
                <option value="">Select Blood Group</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>
        </div>

        <div class="input-group">
            <label>Phone Number</label>
            <input type="text" name="phone" placeholder="01XXX-XXXXXX" required>
        </div>

        <div class="input-group">
            <label>Address</label>
            <input type="text" name="address" placeholder="Enter Address" required>
        </div>

        <button type="submit" class="submit-btn">Register Donor</button>
    </form>
</div>

<?php include "footer.php"; ?>