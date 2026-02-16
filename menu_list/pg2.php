<?php
session_start();
include "alias.php";

$data = $_SESSION['user_data'] = [
      "name"  => "Test2",
      "mobile" => "9878654523"
];
$finalData = applyAlias($data);


?>

<h2>Page 2 - Profile</h2>

<?php foreach($finalData as $col => $val){ ?>
    <p><strong><?php echo $col; ?> :</strong> <?php echo $val; ?></p>
<?php } ?>

<br>
<a href="view.php">Back to Admin</a>
