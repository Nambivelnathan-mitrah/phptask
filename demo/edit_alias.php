<?php
include "alias.php";

if(isset($_POST['update'])) {

    $newAlias = [
        "fname"  => $_POST['fname_alias'],
        "mobile" => $_POST['mobile_alias']
    ];

    updateColumnAlias($newAlias);

    header("Location: view.php");
}
?>

<h2>Edit Column Names</h2>

<form method="post">
    Fname Alias: <input type="text" name="fname_alias"><br><br>
    Mobile Alias: <input type="text" name="mobile_alias"><br><br>

    <button type="submit" name="update">Update</button>
</form>