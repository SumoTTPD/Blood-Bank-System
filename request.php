<?php include "header.php"; ?>
<div class="container">
    <h2>Request Blood</h2>
    <form action="save_request.php" method="POST" class="styled-form">
        <div class="form-group"><label>Patient Name</label><input type="text" name="patient_name" required></div>
        <div class="form-group"><label>Required Blood Group</label>
            <select name="blood_group">
                <option value="A+">A+</option><option value="B+">B+</option><option value="O+">O+</option><option value="AB+">AB+</option>
                <option value="A-">A-</option><option value="B-">B-</option><option value="O-">O-</option><option value="AB-">AB-</option>

            </select>
        </div>
        <div class="form-group"><label>Units Needed</label><input type="number" name="units" required></div>
        <div class="form-group"><label>Hospital Name</label><input type="text" name="hospital" required></div>
<div class="form-group">
    <label>Contact</label>
    <input type="text" name="contact" required>
</div>

<button type="submit" name="submit_request" class="btn-submit">Submit Request</button>
 </form>
</div>
<?php include "footer.php"; ?>