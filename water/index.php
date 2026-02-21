<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Active Users</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Active Users</h2>
<a href="delete.php">Go To Trash</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM users ");

while($row=mysqli_fetch_assoc($result)){
?>

<tr id="row_<?php echo $row['id']; ?>">
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>
<button class="softDelete" data-id="<?php echo $row['id']; ?>">Delete</button>
</td>
</tr>

<?php } ?>
</table>

<script>
$(document).on("click",".softDelete",function(){
    var id=$(this).data("id");
    var row=$("#row_"+id);

    $.post("sd.php",{id:id},function(res){
        if(res==1){
            row.fadeOut(500,function(){ $(this).remove(); });
        }
    });
});
</script>

</body>
</html>

