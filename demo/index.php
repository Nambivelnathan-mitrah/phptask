<?php
session_start();

if(isset($_POST['submit'])) {

    $_SESSION['user_data'] = [
        "fname"  => $_POST['fname'],
        "mobile" => $_POST['mobile']
    ];

    header("Location: view.php");
}
?>

<h2>User Input</h2>

<form method="post">
    Name: <input type="text" name="fname" required><br><br>
    Mobile: <input type="text" name="mobile" required><br><br>
    <button type="submit" name="submit">Submit</button>
</form>

<br>
<a href="edit_alias.php">Edit Column Name</a><br>
<!--<a href="edit_data_alias.php">Edit Column Value</a>-->