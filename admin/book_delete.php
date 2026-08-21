<?php
include 'auth_check.php';
include '../db_connect.php';

if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $delete_sql = "DELETE FROM Book WHERE ID = ?";
    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("i", $id);
    $delete_stmt->execute();

}

header("Location: book_list.php");
exit();
?>

