<?php
session_start();
include 'db_connect.php';

$error = "";
$success = "";

if (isset($_POST['signup_btn'])) {

    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $bdate = $_POST['bdate'];
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!ctype_alnum($password) || strlen($password) != 6) {
        $error = "Password must be alphanumeric and exactly 6 characters long.";
    } elseif (empty($name) || empty($phone) || empty($bdate)) {
        $error = "All fields are required.";
    }

    if ($error == "") {

        // Check if this email is already registered
        $check_sql = "SELECT * FROM Borrower WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "This email is already registered. Please log in instead.";
        } else {
            $insert_sql = "INSERT INTO Borrower (name, phone, Bdate, email, password) VALUES (?, ?, ?, ?, ?)";
            $insert_stmt = $conn->prepare($insert_sql);
            // Store only a salted hash of the password, never the password itself
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert_stmt->bind_param("sssss", $name, $phone, $bdate, $email, $password_hash);
            $insert_stmt->execute();

            $success = "Account created successfully! You can now log in.";
        }

    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library System - Sign Up</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .signup-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            width: 340px;
        }
        .signup-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .signup-box label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .signup-box input {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .signup-box button {
            width: 100%;
            padding: 10px;
            background-color: #2c7be5;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .signup-box button:hover {
            background-color: #1a5bb8;
        }
        .error-msg { color: red; text-align: center; margin-bottom: 10px; }
        .success-msg { color: green; text-align: center; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="signup-box">
        <h2>Borrower Sign Up</h2>

        <?php if (!empty($error)) { ?>
            <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>
        <?php if (!empty($success)) { ?>
            <p class="success-msg"><?php echo htmlspecialchars($success); ?></p>
        <?php } ?>
        <form action="signup.php" method="POST">
            <label for="name">Full Name:</label>
            <input type="text" name="name" id="name" required>

            <label for="phone">Phone:</label>
            <input type="text" name="phone" id="phone" required>

            <label for="bdate">Birth Date:</label>
            <input type="date" name="bdate" id="bdate" required>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password (alphanumeric, 6 chars):</label>
            <input type="password" name="password" id="password" required minlength="6" maxlength="6">

            <button type="submit" name="signup_btn">Sign Up</button>
        </form>
    </div>
</body>
</html>
