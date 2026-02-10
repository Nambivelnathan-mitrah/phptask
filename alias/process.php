<?php
session_start();


$username = $_POST['username'];
$phone    = $_POST['phone_number'];

$_SESSION['name']   = $username;   
$_SESSION['mobile'] = $phone;      

header("Location: home.php");
exit();
?>