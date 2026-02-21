<?php
/*
include 'db_connection.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // SQL to soft delete a record by setting the 'deleted_at' timestamp
    // If you used 'is_deleted' column, the query would be "UPDATE users SET is_deleted = 1 WHERE id = :id"
    $sql = "UPDATE users SET deleted_at = NOW() WHERE id = :id";
    
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Check if any row was affected
        if ($stmt->rowCount()) {
            echo "Record soft deleted successfully.";
        } else {
            echo "No record found with that ID or already soft deleted.";
        }

    } catch (PDOException $e) {
        echo "Error updating record: " . $e->getMessage();
    }

} else {
    echo "Invalid request.";
}

// Redirect back to the main page after a short delay
header("Location: index.php");
exit();
?>
*/?>
<!-- soft_delete.php -->
<?php
include 'db_connection.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("UPDATE users SET deleted_at = NOW() WHERE id = ?");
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
