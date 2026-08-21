<?php
include 'auth_check.php';
include '../db_connect.php';

$error = "";
$success = "";

if (isset($_POST['loan_btn'])) {

    $book_id = $_POST['book_id'];
    $num = $_POST['num'];
    $out_date = $_POST['out_date'];
    $due_date = $_POST['due_date'];

    if (empty($book_id) || empty($num) || empty($out_date) || empty($due_date)) {
        $error = "All fields are required.";
    } else {
        $insert_sql = "INSERT INTO Loan (ID, Num, out_date, due_date) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param("iiss", $book_id, $num, $out_date, $due_date);
        $insert_stmt->execute();
        $success = "Book loaned successfully!";
    }

}

$books = $conn->query("SELECT ID, Title FROM Book ORDER BY Title");
$borrowers = $conn->query("SELECT Num, name FROM Borrower ORDER BY name");

// JOIN query: combines Loan + Book + Borrower so we show readable
// titles and names instead of raw ID/Num foreign key numbers.
$history_sql = "SELECT Loan.LoanID, Book.Title, Borrower.name, Loan.out_date, Loan.due_date
                 FROM Loan
                 JOIN Book ON Loan.ID = Book.ID
                 JOIN Borrower ON Loan.Num = Borrower.Num
                 ORDER BY Loan.out_date DESC";
$history = $conn->query($history_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loan a Book</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        .form-box { max-width: 400px; margin-bottom: 30px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        select, input[type="date"] { width: 100%; padding: 8px; margin-bottom: 15px; box-sizing: border-box; }
        button { padding: 10px 20px; background-color: #2c7be5; color: white; border: none; border-radius: 4px; cursor: pointer; }
        table { border-collapse: collapse; width: 100%; max-width: 750px; }
        th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
        th { background-color: #2c7be5; color: white; }
        .error-msg { color: red; }
        .success-msg { color: green; }
    </style>
</head>
<body>
    <h1>Loan a Book</h1>
    <p><a href="dashboard.php">Dashboard</a></p>

    <?php if (!empty($error)) { ?><p class="error-msg"><?php echo htmlspecialchars($error); ?></p><?php } ?>
    <?php if (!empty($success)) { ?><p class="success-msg"><?php echo htmlspecialchars($success); ?></p><?php } ?>

    <div class="form-box">
        <form action="loan_book.php" method="POST">
            <label for="book_id">Book:</label>
            <select name="book_id" id="book_id" required>
                <option value="">-- Select Book --</option>
                <?php while ($b = $books->fetch_assoc()) { ?>
                    <option value="<?php echo $b['ID']; ?>"><?php echo htmlspecialchars($b['Title']); ?></option>
                <?php } ?>
            </select>

            <label for="num">Borrower:</label>
            <select name="num" id="num" required>
                <option value="">-- Select Borrower --</option>
                <?php while ($br = $borrowers->fetch_assoc()) { ?>
                    <option value="<?php echo $br['Num']; ?>"><?php echo htmlspecialchars($br['name']); ?></option>
                <?php } ?>
            </select>

            <label for="out_date">Out Date:</label>
            <input type="date" name="out_date" id="out_date" required>

            <label for="due_date">Due Date:</label>
            <input type="date" name="due_date" id="due_date" required>

            <button type="submit" name="loan_btn">Loan Book</button>
        </form>
    </div>

    <h2>Loan History</h2>
    <table>
        <tr><th>Book Title</th><th>Borrower Name</th><th>Out Date</th><th>Due Date</th></tr>
        <?php while ($row = $history->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['Title']); ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['out_date']); ?></td>
            <td><?php echo htmlspecialchars($row['due_date']); ?></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
