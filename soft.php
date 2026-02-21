<?php
/*
// Simulate data retrieved from the backend (database)
$items = [
    ['id' => 1, 'name' => 'Item A'],
    ['id' => 2, 'name' => 'Item B'],
    ['id' => 3, 'name' => 'Item C'],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Frontend Soft Delete</title>
    <script src="https://code.jquery.com"></script>
</head>
<body>
    <h2>Items List (Backend Data Unchanged)</h2>
    <div id="items-list">
        <?php foreach ($items as $item): ?>
            <!-- Each item is wrapped in a div with a unique ID -->
            <div id="item-<?php echo $item['id']; ?>" class="item">
                <?php echo htmlspecialchars($item['name']); ?>
                <!-- The delete button calls a JavaScript function -->
                <button onclick="softDeleteFrontend(<?php echo $item['id']; ?>)">Soft Delete Frontend</button>
            </div>
        <?php endforeach; ?>
    </div>

    <script type="text/javascript">
        // JavaScript function to handle the "soft delete" on the frontend
        function softDeleteFrontend(itemId) {
            // Find the item element by its ID
            const itemElement = document.getElementById('item-' + itemId);

            if (itemElement) {
                // Hide the element from the display
                itemElement.style.display = 'none';
                console.log('Item ' + itemId + ' soft deleted (hidden) on frontend.');
                // No backend request is made. The data remains in the database.
            }
        }
    </script>
</body>
</html>



-- Add a 'deleted_at' column to an existing table
ALTER TABLE users ADD COLUMN deleted_at TIMESTAMP NULL DEFAULT NULL;

-- Or create a new table with the column
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    deleted_at TIMESTAMP NULL DEFAULT NULL
);

<!-- soft_delete.php -->
<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("UPDATE your_table SET deleted_at = NOW() WHERE id = ?");
    $stmt->bind_param("i", $id); // "i" indicates the parameter is an integer

    if ($stmt->execute()) {
        echo "Record soft-deleted successfully.";
    } else {
        echo "Error updating record: " . $conn->error;
    }

    $stmt->close();
    $conn->close();

    // Redirect back to the main viewing page
    header("Location: index.php");
    exit();
}
?>
*/?>
<button class="deleteBtn" data-id="1">Delete</button>

$(document).on("click", ".deleteBtn", function(){
    var id = $(this).data("id");
    var row = $(this).closest("tr");

    $.ajax({
        url: "delete.php",
        type: "POST",
        data: {id:id},
        success: function(response){
            if(response == 1){
                row.remove();   // Remove from UI
                alert("Deleted successfully");
            }else{
                alert("Delete failed");
            }
        }
    });
});


<?php
$conn = mysqli_connect("localhost","root","","test");

$id = $_POST['id'];

$sql = "DELETE FROM users WHERE id = $id";

if(mysqli_query($conn, $sql)){
    echo 1;
}else{
    echo 0;
}
?>