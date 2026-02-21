<?php
include "db.php";
$id=$_POST['id'];

$sql="UPDATE users SET status=0 WHERE id='$id'";

if(mysqli_query($conn,$sql)){
    echo 1;
}else{
    echo 0;
}
?>
