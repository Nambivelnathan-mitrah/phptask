<?php
session_start();
include "alias.php";

$data = $_SESSION['user_data'] ?? [];
$finalData = applyAlias($data);

$values = array_values($finalData);
?>

<h2>Page 1</h2>

<p>Welcome, <?php echo $values[0] ?? ''; ?></p>
<p><?php echo array_keys($finalData)[1] ?? ''; ?> : <?php echo $values[1] ?? ''; ?></p>

<br>
<a href="view.php">Back to Admin</a>