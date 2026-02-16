
<?php
session_start();
include "alias.php";

$data = $_SESSION['user_data'] ?? [
     
];
$finalData = applyAlias($data);
?>

<h2>Admin Table View</h2>

<table border="1" cellpadding="10">
      
      


<tbody>


<tr>
        <th>Menu List</th>
    <?php foreach($finalData as $col => $val){ ?>
    <td><?php echo $col; ?></td>
    <?php } ?>
  
</tr>
<tr>
        <th>View</th>   
<td><a href="edit_alias.php">Edit </a><br></td>
<td><a href="edit_2.php">Edit </a><br></td>
</tr>
</tbody>

</table>

<br>

<br>
<a href="pg1.php">Go to Page 1</a><br>
<br>
<a href="pg2.php">Go to Page 2</a><br>
<br>
