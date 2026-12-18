<?php
include 'auth_check.php';
include '../db_connect.php';

$error = "";
$success = "";

if (isset($_POST['add_btn'])) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $bdate = $_POST['bdate'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($name) || empty($phone) || empty($bdate)) {
        $error = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!ctype_alnum($password) || strlen($password) != 6) {
        $error = "Password must be alphanumeric and exactly 6 characters long.";
    } else {

        $check_sql = "SELECT * FROM Borrower WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "This email is already registered.";
        } else {
            $insert_sql = "INSERT INTO Borrower (name, phone, Bdate, email, password) VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            // Store only a salted hash of the password, never the password itself
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt->bind_param("sssss", $name, $phone, $bdate, $email, $password_hash);
            $insert_stmt->execute();
            $success = "Borrower added successfully!";
        }

    }

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Borrower</title>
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
    <h1>Add New Borrower</h1>
    <p><a href="borrower_list.php">Back to Borrower List</a></p>

    <?php if (!empty($error)) { ?>
        <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
    <?php } ?>
    <?php if (!empty($success)) { ?>
        <p class="success-msg"><?php echo htmlspecialchars($success); ?></p>
    <?php } ?>

    <div class="form-box">
        <form action="borrower_add.php" method="POST">
            <label for="name">Full Name:</label>
            <input type="text" name="name" id="name" required>

            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" required>

            <label for="bdate">Birth Date:</label>
            <input type="date" name="bdate" id="bdate" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password (alphanumeric, 6 chars):</label>
            <input type="text" name="password" id="password" required minlength="6" maxlength="6">

            <button type="submit" name="add_btn">Add Borrower</button>
        </form>
    </div>
</body>
</html>
