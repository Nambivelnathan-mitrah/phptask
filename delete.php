<?php/*/ 1. Connect to the database
$conn = new mysqli('localhost', 'username', 'password', 'database');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Get the ID of the data to delete from the client-side request
$userId = $_GET['id']; // Example: delete.php?id=5

// 3. Prepare the SQL statement to delete only that specific record
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId); // "i" indicates the variable is an integer

// 4. Execute the query
if ($stmt->execute()) {
    echo "Record deleted successfully from the server.";
    // Optionally redirect back to the main list
    // header("Location: list_users.php");
} else {
    echo "Error deleting record: " . $conn->error;
}

// 5. Close connections
$stmt->close();
$conn->close();
*/?>

<?php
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
