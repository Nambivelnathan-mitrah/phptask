<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>User Form</title>
</head>
<body>

<h2>Enter Details</h2>

<form action="process.php" method="POST">
    Username: <input type="text" name="username" required><br><br>
    Phone Number: <input type="text" name="phone_number" required><br><br>
    <button type="submit">Submit</button>
</form>

</body>
</html>