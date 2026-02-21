<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
<title>Trash Users</title>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Trash Users</h2>
<a href="index.php">Back To Active</a>

<table border="1" cellpadding="10">
<tr>
<th>ID</th>
<th>Name</th>
<th>Phone</th>
<th>Action</th>
</tr>

<?php
$sql="SELECT * FROM users ";
$result=mysqli_query($conn,$sql);

while($row=mysqli_fetch_assoc($result)){
?>

<tr id="row_<?php echo $row['id']; ?>">
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td>
<button class="restore" data-id="<?php echo $row['id']; ?>">Restore</button>
<button class="permanentDelete" data-id="<?php echo $row['id']; ?>">Delete Permanently</button>
</td>
</tr>

<?php } ?>
</table>

<script>
$(document).on("click",".restore",function(){
    var id=$(this).data("id");
    var row=$("#row_"+id);

    $.post("restore.php",{id:id},function(res){
        if(res==1){
            row.fadeOut(500,function(){ $(this).remove(); });
        }
    });
});

$(document).on("click",".permanentDelete",function(){
    var id=$(this).data("id");
    var row=$("#row_"+id);

    $.post("permanent_delete.php",{id:id},function(res){
        if(res==1){
            row.fadeOut(500,function(){ $(this).remove(); });
        }
    });
});
</script>

</body>
</html>