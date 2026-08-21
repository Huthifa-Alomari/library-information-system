<?php
include 'auth_check.php';
include '../db_connect.php';

$error = "";
$success = "";

if (isset($_POST['add_btn'])) {

    $id = trim($_POST['id']);
    $title = trim($_POST['title']);
    $publisher = trim($_POST['publisher']);
    $edition = trim($_POST['edition']);
    $price = trim($_POST['price']);

    if (empty($id) || empty($title) || empty($price)) {
        $error = "Book ID, Title, and Price are required.";
    } elseif (!is_numeric($id) || !is_numeric($price)) {
        $error = "Book ID and Price must be numeric.";
    } else {

        $check_sql = "SELECT * FROM Book WHERE ID = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("i", $id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "A book with this ID already exists.";
        } else {
            $insert_sql = "INSERT INTO Book (ID, Title, Publisher, edition, price) VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->bind_param("isssd", $id, $title, $publisher, $edition, $price);
            $insert_stmt->execute();
            $success = "Book added successfully!";
        }

    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-box { max-width: 400px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #2c7be5; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error-msg { color: red; }
        .success-msg { color: green; }
    </style>
</head>
<body>
    <h1>Add New Book</h1>
    <p><a href="book_list.php">Back to Book List</a></p>

    <?php if (!empty($error)) { ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>
    <?php if (!empty($success)) { ?>
        <p class="success-msg"><?php echo htmlspecialchars($success); ?></p>
    <?php } ?>

    <div class="form-box">
        <form action="book_add.php" method="POST">
            <label for="id">Book ID:</label>
            <input type="text" name="id" id="id" required>

            <label for="title">Title:</label>
            <input type="text" name="title" id="title" required>

            <label for="publisher">Publisher:</label>
            <input type="text" name="publisher" id="publisher">

            <label for="edition">Edition:</label>
            <input type="text" name="edition" id="edition">

            <label for="price">Price:</label>
            <input type="text" name="price" id="price" required>

            <button type="submit" name="add_btn">Add Book</button>
        </form>
    </div>
</body>
</html>
