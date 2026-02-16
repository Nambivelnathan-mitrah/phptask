<?php
include "alias.php";

if(isset($_POST['update'])) {

    $newAlias = [
        "mobile" => $_POST['mobile_alias']
    ];

    updateColumnAlias($newAlias);

    header("Location: view.php");
}
?>

<h2>Edit </h2>

<form method="post">

    Mobile Alias: <input type="text" name="mobile_alias"><br><br>

    <button type="submit" name="update">Update</button>
</form>