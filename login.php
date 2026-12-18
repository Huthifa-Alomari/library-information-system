<?php
session_start();
include 'db_connect.php';
if (isset($_POST['login_btn'])) {

    $role = $_POST['role'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $error = "";

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!ctype_alnum($password) || strlen($password) != 6) {
        $error = "Password must be alphanumeric and exactly 6 characters long.";
    }
    if ($error == "") {

        if ($role == "admin") {
            $sql = "SELECT * FROM Admin WHERE email = ?";
        } else {
            $sql = "SELECT * FROM Borrower WHERE email = ?";
        }

        // Using a prepared statement (bind_param) to safely insert user input into the query
        // and prevent SQL injection.
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->num_rows == 1 ? $result->fetch_assoc() : null;

        // Passwords are stored as hashes, so compare with password_verify()
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);   // new session ID after login (prevents session fixation)
            $_SESSION['role'] = $role;
            $_SESSION['email'] = $email;
            if ($role == "admin") {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: welcome.php");
            }
            exit();
        } else {
            $error = "Invalid email or password.";
        }

    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Library System - Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.15);
            width: 320px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-box label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .login-box input[type="email"],
        .login-box input[type="password"],
        .login-box select {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .login-box button {
            width: 100%;
            padding: 10px;
            background-color: #2c7be5;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .login-box button:hover {
            background-color: #1a5bb8;
        }
        .error-msg {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Library System Login</h2>

        <?php if (!empty($error)) { ?>
            <p class="error-msg"><?php echo htmlspecialchars($error); ?></p>
        <?php } ?>
        <form action="login.php" method="POST">
            <label for="role">Login As:</label>
            <select name="role" id="role" required>
                <option value="admin">Admin</option>
                <option value="borrower">Borrower</option>
            </select>

            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required minlength="6" maxlength="6">

            <button type="submit" name="login_btn">Login</button>
        </form>
    </div>
</body>
</html>
