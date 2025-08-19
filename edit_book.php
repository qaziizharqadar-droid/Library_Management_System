<?php
session_start();



include('database.php');
?>
<?php

// Fetch book record
if (isset($_GET['id'])) {
    $book_id = intval($_GET['id']);
    $query = "SELECT * FROM books WHERE book_id = $book_id";
    $result = mysqli_query($conn, $query);
    if (!$result || mysqli_num_rows($result) == 0) {
        die("Book not found.");
    } else {
        $row = mysqli_fetch_assoc($result);
    }
}

// Handle update
if (isset($_POST['update_book'])) {
    $book_id = intval($_POST['book_id']);
    $title = $_POST['title'];
    $author = $_POST['author'];
    $publication_year = $_POST['publication_year'];
    $isbn = $_POST['isbn'];
    $category_id = $_POST['category_id'];

    $query = "UPDATE books SET 
                title = '$title', 
                author = '$author', 
                publication_year = '$publication_year', 
                isbn = '$isbn', 
                category_id = '$category_id' 
              WHERE book_id = $book_id";

    $result = mysqli_query($conn, $query);
    if (!$result) {
die("Query failed: " . mysqli_error($conn));
}
else{
header("location:manage_book.php");
}
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link href="./assets/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Book Details</h2>
        <form method="POST" action="edit_book.php">
            <input type="hidden" name="book_id" value="<?php echo $row['book_id']; ?>">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Author</label>
                <input type="text" name="author" class="form-control" value="<?php echo $row['author']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Publication Year</label>
                <input type="text" name="publication_year" class="form-control" value="<?php echo $row['publication_year']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ISBN</label>
                <input type="text" name="isbn" class="form-control" value="<?php echo $row['isbn']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category ID</label>
                <input type="text" name="category_id" class="form-control" value="<?php echo $row['category_id']; ?>" required>
            </div>

            <button  href="manage_book.php" type="submit" name="update_book" class="btn btn-primary">Update Book</button>
            <a href="manage_book.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="./assets/bundle.min.js"></script>
</body>
</html>
