<?php
include 'auth_check.php';
include '../db_connect.php';

$sql = "SELECT * FROM Borrower";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Borrowers</title>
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
    <h1>All Borrowers</h1>
    <div class="top-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="borrower_add.php">Add New Borrower</a>
        <a href="../logout.php">Logout</a>
    </div>
    <table>
        <tr>
            <th>Num</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Birth Date</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['Num']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['phone']); ?></td>
            <td><?php echo htmlspecialchars($row['Bdate']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td>
                <a href="borrower_delete.php?num=<?php echo $row['Num']; ?>" onclick="return confirm('Delete this borrower?');">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
