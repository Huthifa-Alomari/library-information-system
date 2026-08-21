<?php
include 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        a { display: block; margin-bottom: 10px; font-size: 18px; }
    </style>
</head>
<body>
    <h1>Admin Dashboard</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['email']); ?></p>

    <a href="book_list.php">Manage Books</a>
    <a href="borrower_list.php">Manage Borrowers</a>
    <a href="sell_book.php">Sell a Book</a>
    <a href="loan_book.php">Loan a Book</a>
    <a href="../contact.php">Contact Page</a>
    <a href="../logout.php">Logout</a>
</body>
</html>
