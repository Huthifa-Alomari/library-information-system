<?php
session_start();

if (!isset($_SESSION['role'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
</head>
<body>
    <h1>Welcome!</h1>
    <p>You are logged in as: <strong><?php echo htmlspecialchars($_SESSION['role']); ?></strong></p>
    <p>Email: <?php echo htmlspecialchars($_SESSION['email']); ?></p>
</body>
</html>
