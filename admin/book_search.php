<?php
include 'auth_check.php';
include '../db_connect.php';

$results = null;
$keyword = "";

if (isset($_GET['keyword']) && trim($_GET['keyword']) != "") {

    $keyword = trim($_GET['keyword']);
    $search_term = "%" . $keyword . "%";

    $sql = "SELECT * FROM Book WHERE Title LIKE ? OR Publisher LIKE ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $results = $stmt->get_result();

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Books</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 100%; max-width: 800px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #2c7be5; color: white; }
        input[type="text"] { padding: 8px; width: 250px; }
        button { padding: 8px 16px; }
    </style>
</head>
<body>
    <h1>Search Books</h1>
    <p><a href="book_list.php">Back to Book List</a></p>

    <form action="book_search.php" method="GET">
        <input type="text" name="keyword" placeholder="Search by title or publisher" value="<?php echo htmlspecialchars($keyword); ?>">
        <button type="submit">Search</button>
    </form>

    <br>

    <?php if ($results !== null) { ?>
        <?php if ($results->num_rows > 0) { ?>
        <table>
            <tr><th>ID</th><th>Title</th><th>Publisher</th><th>Edition</th><th>Price</th></tr>
            <?php while ($row = $results->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['ID']); ?></td>
                <td><?php echo htmlspecialchars($row['Title']); ?></td>
                <td><?php echo htmlspecialchars($row['Publisher']); ?></td>
                <td><?php echo htmlspecialchars($row['edition']); ?></td>
                <td><?php echo htmlspecialchars($row['price']); ?></td>
            </tr>
            <?php } ?>
        </table>
        <?php } else { ?>
            <p>No books found matching "<?php echo htmlspecialchars($keyword); ?>".</p>
        <?php } ?>
    <?php } ?>
</body>
</html>
