<?php
include 'auth_check.php';
include '../db_connect.php';

if (isset($_GET['num'])) {

    $num = $_GET['num'];

    $delete_sql = "DELETE FROM Borrower WHERE Num = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $num);
    $delete_stmt->execute();

}

header("Location: borrower_list.php");
exit();
?>
