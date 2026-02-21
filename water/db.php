<?php

$servername = "localhost";
$username = "root"; 
$password = "";     
$dbname = "softdb";

$conn = new mysqli($servername, $username, $password, $dbname);

if(!$conn){
    die("Connection Failed");
}
?>