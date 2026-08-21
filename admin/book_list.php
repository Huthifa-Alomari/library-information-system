<?php
include 'auth_check.php';
include '../db_connect.php';

$sql = "SELECT * FROM Book";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Books</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #2c7be5; color: white; }
        tr:nth-child(even) { background-color: #f4f4f4; }
        .top-links { margin-bottom: 15px; }
        .top-links a { margin-right: 15px; }
    </style>
</head>
<body>
    <h1>All Books</h1>
    <div class="top-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="book_add.php">Add New Book</a>
        <a href="../logout.php">Logout</a>
    </div>
    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Publisher</th>
            <th>Edition</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['ID']); ?></td>
            <td><?php echo htmlspecialchars($row['Title']); ?></td>
            <td><?php echo htmlspecialchars($row['Publisher']); ?></td>
            <td><?php echo htmlspecialchars($row['edition']); ?></td>
            <td><?php echo htmlspecialchars($row['price']); ?></td>
            <td>
                <a href="book_update.php?id=<?php echo $row['ID']; ?>">Edit</a> |
                <a href="book_delete.php?id=<?php echo $row['ID']; ?>" onclick="return confirm('Delete this book?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>

