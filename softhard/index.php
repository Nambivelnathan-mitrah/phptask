<?php
/*
include 'db_connection.php';

// Fetch only non-deleted records
// If you used 'is_deleted' column, the query would be "SELECT * FROM users WHERE is_deleted = 0"
$sql = "SELECT * FROM users WHERE deleted_at IS NULL";
$stmt = $pdo->query($sql);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User List (Soft Delete)</title>
    <style>
        table, th, td {
            border: 1px solid black;
            border-collapse: collapse;
            padding: 8px;
        }
    </style>
</head>
<body>
    <h2>User List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user): ?>
            <tr>
                <td><?php echo htmlspecialchars($user['id']); ?></td>
                <td><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td>
                    <!-- Link to the softdelete script, passing the user ID -->
                    <a href="softdelete.php?id=<?php echo htmlspecialchars($user['id']); ?>" onclick="return confirm('Are you sure you want to soft delete this user?');">Soft Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
*/
?>
<?php
include 'db_connection.php';

// Select only records where deleted_at is NULL (not deleted)
$sql = "SELECT id, name, deleted_at FROM users WHERE deleted_at IS NULL";
$result = $conn->query($sql);
?>

<table>
    <!-- Table headers -->
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><a href="softdelete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?');">Delete</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php $conn->close(); ?>
