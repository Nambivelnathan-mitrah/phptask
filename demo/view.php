
<?php
session_start();
include "alias.php";

$data = $_SESSION['user_data'] ?? [];
$finalData = applyAlias($data);
?>

<h2>Admin Table View</h2>

<table border="1" cellpadding="10">
<tr>
<?php foreach($finalData as $col => $val){ ?>
    <th><?php echo $col; ?></th>
<?php } ?>
</tr>

<tr>
<?php foreach($finalData as $val){ ?>
    <td><?php echo $val; ?></td>
<?php } ?>
</tr>
</table>

<br>
<a href="edit_alias.php">Edit Column Name</a><br>
<br>
<a href="pg1.php">Go to Page 1</a><br>
<br>
<a href="pg2.php">Go to Page 2</a><br>
<br>
<a href="index.php">Back</a>