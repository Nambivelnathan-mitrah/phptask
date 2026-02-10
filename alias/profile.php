<?php
session_start();
if (!isset($_SESSION['name'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h2>Profile Page</h2>

Welcome, <?php echo $_SESSION['name']; ?>!<br>
Your Mobile Number is <?php echo $_SESSION['mobile']; ?><br><br>

<a href="home.php">Back to Home</a>

</body>
</html>