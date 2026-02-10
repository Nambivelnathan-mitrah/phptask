<?php
session_start();


$username = $_POST['username'];
$phone    = $_POST['phone_number'];

$_SESSION['name']   = $username;   // username → name
$_SESSION['mobile'] = $phone;      // phone_number → mobile

header("Location: home.php");
exit();
?>