<?php
include 'auth_check.php';
include '../db_connect.php';

$error = "";
$success = "";

if (isset($_GET['id'])) {
    $id = $_GET['id'];
} elseif (isset($_POST['id'])) {
    $id = $_POST['id'];
} else {
    header("Location: book_list.php");
    exit();
}

if (isset($_POST['update_btn'])) {

    $title = trim($_POST['title']);
    $publisher = trim($_POST['publisher']);
    $edition = trim($_POST['edition']);
    $price = trim($_POST['price']);

    if (empty($title) || empty($price) || !is_numeric($price)) {
        $error = "Title is required and Price must be numeric.";
    } else {
        $update_sql = "UPDATE Book SET Title = ?, Publisher = ?, edition = ?, price = ? WHERE ID = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("sssdi", $title, $publisher, $edition, $price, $id);
        $update_stmt->execute();
        $success = "Book updated successfully!";
    }

}

$book_sql = "SELECT * FROM Book WHERE ID = ?";
$book_stmt = $conn->prepare($book_sql);
$book_stmt->bind_param("i", $id);
$book_stmt->execute();
$book_result = $book_stmt->get_result();
$book = $book_result->fetch_assoc();

if (!$book) {
    header("Location: book_list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Book</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-box { max-width: 400px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        input[readonly] { background-color: #eee; }
        button { padding: 10px 20px; background-color: #2c7be5; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error-msg { color: red; }
        .success-msg { color: green; }
    </style>
</head>
<body>
    <h1>Update Book</h1>
    <p><a href="book_list.php">Back to Book List</a></p>

    <?php if (!empty($error)) { ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>
    <?php if (!empty($success)) { ?>
        <p class="success-msg"><?php echo htmlspecialchars($success); ?></p>
    <?php } ?>

    <div class="form-box">
        <form action="book_update.php" method="POST">
            <label>Book ID:</label>
            <input type="text" value="<?php echo htmlspecialchars($book['ID']); ?>" readonly>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($book['ID']); ?>">

            <label for="title">Title:</label>
            <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($book['Title']); ?>" required>

            <label for="publisher">Publisher:</label>
            <input type="text" name="publisher" id="publisher" value="<?php echo htmlspecialchars($book['Publisher']); ?>">

            <label for="edition">Edition:</label>
            <input type="text" name="edition" id="edition" value="<?php echo htmlspecialchars($book['edition']); ?>">

            <label for="price">Price:</label>
            <input type="text" name="price" id="price" value="<?php echo htmlspecialchars($book['price']); ?>" required>

            <button type="submit" name="update_btn">Save Changes</button>
        </form>
    </div>
</body>
</html>
