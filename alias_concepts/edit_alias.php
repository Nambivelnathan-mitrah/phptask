<?php
include "alias.php";

if(isset($_POST['update'])) {

    $newAlias = [
        "user"  => $_POST['name_alias'],
        "number" => $_POST['mobile_alias']  
    ];
    updateColumnAlias($newAlias);

    header("Location: view.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
     <link rel="stylesheet" href="style.css">
</head>


<body>
<div class="container">
<h2>Edit Column Names</h2>
<form method="post">
    Name Alias: 
    <input type="text" name="name_alias" required><br><br>
    Mobile Alias: <input type="text" name="mobile_alias" required><br><br>
<div class="button">
    <button type="submit" name="update">Update</button>
    <button type="reset" name="reset"><a href="view.php">Cancel</a></button>
</div>
</form>
</div>
</body>
</html>