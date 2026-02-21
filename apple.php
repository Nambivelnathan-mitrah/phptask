data json alias
{
    "fname": {},
    "mobile": {}
}


alis.php 

<?php

function getColumnAlias() {
    return json_decode(file_get_contents("alias.json"), true);
}

function getDataAlias() {
    return json_decode(file_get_contents("data_alias.json"), true);
}

function updateColumnAlias($newAlias) {
    file_put_contents("alias.json", json_encode($newAlias, JSON_PRETTY_PRINT));
}

function updateDataAlias($newAlias) {
    file_put_contents("data_alias.json", json_encode($newAlias, JSON_PRETTY_PRINT));
}

function applyAlias($data) {

    $columnAlias = getColumnAlias();
    $dataAlias   = getDataAlias();

    $final = [];

    foreach ($data as $key => $value) {

        $newKey = isset($columnAlias[$key]) ? $columnAlias[$key] : $key;

        if(isset($dataAlias[$key][$value])) {
            $value = $dataAlias[$key][$value];
        }

        $final[$newKey] = $value;
    }

    return $final;
}
?>




index.php 

<?php
session_start();

if(isset($_POST['submit'])) {

    $_SESSION['user_data'] = [
        "fname"  => $_POST['fname'],
        "mobile" => $_POST['mobile']
    ];

    header("Location: view.php");
}
?>

<h2>User Input</h2>

<form method="post">
    Name: <input type="text" name="fname" required><br><br>
    Mobile: <input type="text" name="mobile" required><br><br>
    <button type="submit" name="submit">Submit</button>
</form>

<br>
<a href="edit_alias.php">Edit Column Name</a><br>
<a href="edit_data_alias.php">Edit Column Value</a>


iew.php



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
<a href="page1.php">Go to Page 1</a><br>
<a href="page2.php">Go to Page 2</a><br>
<a href="index.php">Back</a>

















pg1 .php

<?php
session_start();
include "alias.php";

$data = $_SESSION['user_data'] ?? [];
$finalData = applyAlias($data);

$values = array_values($finalData);
?>

<h2>Page 1</h2>

<p>Welcome <?php echo $values[0] ?? ''; ?></p>
<p><?php echo array_keys($finalData)[1] ?? ''; ?> : <?php echo $values[1] ?? ''; ?></p>

<br>
<a href="view.php">Back to Admin</a>







pg1.php

<?php
session_start();
include "alias.php";

$data = $_SESSION['user_data'] ?? [];
$finalData = applyAlias($data);
?>

<h2>Page 2 - Profile</h2>

<?php foreach($finalData as $col => $val){ ?>
    <p><strong><?php echo $col; ?> :</strong> <?php echo $val; ?></p>
<?php } ?>

<br>
<a href="view.php">Back to Admin</a>




edit alis
php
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



edit data 



<?php
include "alias.php";

if(isset($_POST['update'])) {

    $dataAlias = getDataAlias();

    $column = $_POST['column'];
    $oldVal = $_POST['old_value'];
    $newVal = $_POST['new_value'];

    $dataAlias[$column][$oldVal] = $newVal;

    updateDataAlias($dataAlias);

    header("Location: view.php");
}
?>

<h2>Edit Column Value</h2>

<form method="post">
    Column:
    <select name="column">
        <option value="fname">fname</option>
        <option value="mobile">mobile</option>
    </select><br><br>

    Old Value: <input type="text" name="old_value"><br><br>
    New Value: <input type="text" name="new_value"><br><br>

    <button type="submit" name="update">Update</button>
</form>

--------$_COOKIE

<?php

function getColumnAlias() {
    return json_decode(file_get_contents("alias.json"), true);
}
/*
function getDataAlias() {
    return json_decode(file_get_contents("data_alias.json"), true);
}
*/
function updateColumnAlias($newAlias) {
    file_put_contents("alias.json", json_encode($newAlias, JSON_PRETTY_PRINT));
}
/*
function updateDataAlias($newAlias) {
    file_put_contents("data_alias.json", json_encode($newAlias, JSON_PRETTY_PRINT));
}
*/
function applyAlias($data) {

    $columnAlias = getColumnAlias();
 /*   $dataAlias   = getDataAlias(); */

    $final = [];

    foreach ($data as $key => $value) {

        $newKey = isset($columnAlias[$key]) ? $columnAlias[$key] : $key;

     /*   if(isset($dataAlias[$key][$value])) {
            $value = $dataAlias[$key][$value];
        }
      */
        $final[$newKey] = $value;
    }

    return $final;
}
?>




---------------------------$_COOKIE----------$_COOKIE




------------------------------------------$_COOKIE

<?php
// Original Data (like DB data)
$data = [
    "name" => "Nambi",
    "phonenumber" => "9876543210"
];

// PHP Alias Mapping
$alias = [
    "name" => "username",
    "phonenumber" => "mobile"
];

// Function to convert original keys to alias keys
function applyAlias($data, $alias) {
    $newData = [];

    foreach ($data as $key => $value) {
        if (isset($alias[$key])) {
            $newKey = $alias[$key];  
            $newData[$newKey] = $value;
        } else {
            $newData[$key] = $value;
        }
    }

    return $newData;
}
?>



admin 

<?php
include "data.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data["name"] = $_POST["name"];
    $data["phonenumber"] = $_POST["phonenumber"];
}

// Apply alias for display
$aliasData = applyAlias($data, $alias);
?>

<h2>Admin Page</h2>

<form method="POST">
    Name:
    <input type="text" name="name" value="<?php echo $data['name']; ?>">
    <br><br>

    Phone Number:
    <input type="text" name="phonenumber" value="<?php echo $data['phonenumber']; ?>">
    <br><br>

    <button type="submit">Update</button>
</form>

<hr>

<h3>After Alias Applied:</h3>
Username: <?php echo $aliasData['username']; ?> <br>
Mobile: <?php echo $aliasData['mobile']; ?>

<br><br>
<a href="page1.php">Go to Page1</a> |
<a href="page2.php">Go to Page2</a>

--------------
<?php
include "data.php";

$aliasData = applyAlias($data, $alias);
?>

<h2>Page 1</h2>

Welcome <?php echo $aliasData['username']; ?> <br>
Your Mobile: <?php echo $aliasData['mobile']; ?>

<br><br>
<a href="admin.php">Back to Admin</a>

-----------
<?php
include "data.php";

$aliasData = applyAlias($data, $alias);
?>

<h2>Page 2</h2>

Hello <?php echo $aliasData['username']; ?> <br>
Contact: <?php echo $aliasData['mobile']; ?>

<br><br>
<a href="admin.php">Back to Admin</a>
