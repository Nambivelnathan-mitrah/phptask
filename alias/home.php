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
    <title>Home</title>
</head>
<body>

<h2>Home Page</h2>

Name: <?php echo $_SESSION['name']; ?><br>
Mobile Number: <?php echo $_SESSION['mobile']; ?><br><br>

<a href="profile.php">Go to Profile</a><br>
<a href="logout.php">Logout</a>

</body>
</html>