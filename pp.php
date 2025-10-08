<?php
// Show dropdown in a form
echo '
<form method="POST">
    <label for="gender">Gender</label>
    <select id="gender" name="gender">
        <option value="">Choose</option>
        <option value="female">Female</option>
        <option value="male">Male</option>
    </select>
    <input type="submit" value="Search">
</form>
';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gender']) && $_POST['gender'] !== '') {
    $gender = $_POST['gender'];  // This will now be "male" or "female"
    echo "You selected gender: $gender";
} else {
    echo "Please select a gender and click Search.";
}
?>