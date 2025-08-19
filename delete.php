<?php
session_start();



include('database.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Safely convert to integer
    $query = "DELETE FROM books WHERE book_id = $id";
    $result = mysqli_query($conn, $query);
    
    if (!$result) {
        die("Deletion failed: " . mysqli_error($conn));
    }

    header("Location: manage_book.php");
    exit;
}
?>
