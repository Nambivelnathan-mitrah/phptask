<?php
include "alias.php";

if(isset($_POST['update'])) {

    $newAlias = [
        "name"  => $_POST['name_alias']
        
    ];

    updateColumnAlias($newAlias);

    header("Location: view.php");
}
?>

<h2>Edit Column Names</h2>

<form method="post">
    Name Alias: <input type="text" name="name_alias"><br><br>


    <button type="submit" name="update">Update</button>
</form>