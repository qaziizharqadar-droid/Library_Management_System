<?php
session_start();



include('database.php');

// Fetch loan record by ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM book_loans WHERE id = $id";
    $result = mysqli_query($conn, $query);
    if (!$result || mysqli_num_rows($result) == 0) {
        die("Book not found.");
    } else {
        $row = mysqli_fetch_assoc($result);
    }
}

// Handle update
if (isset($_POST['submit'])) {
    $id = intval($_POST['id']);
    $bookid = $_POST['bookId'];
    $studentid = $_POST['studentId'];
    $loanDate = $_POST['loanDate'];
    $returnDate = $_POST['returnDate'];

    $query = "UPDATE book_loans SET 
                book_id = '$bookid', 
                student_id = '$studentid', 
                loan_date = '$loanDate', 
                return_date = '$returnDate' 
              WHERE id = $id";

    $result = mysqli_query($conn, $query);
    if (!$result) {
        die("Query failed: " . mysqli_error($conn));
    } else {
        header("location:manage_loan.php");
        exit();
    }
}

// Fetch book and student data for dropdowns
$books = mysqli_query($conn, "SELECT book_id, title FROM books");
$students = mysqli_query($conn, "SELECT id, name FROM students");
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book Loan</title>
    <link href="./assets/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Book Loan</h2>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <!-- Book Dropdown -->
            <div class="mb-3">
                <label for="bookId" class="form-label">Book</label>
                <select name="bookId" class="form-control" required>
                    <option value="">-- Select Book --</option>
                    <?php while ($book = mysqli_fetch_assoc($books)) { ?>
                        <option value="<?= $book['book_id'] ?>" <?= ($book['book_id'] == $row['book_id']) ? 'selected' : '' ?>>
                            <?= $book['title'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Student Dropdown -->
            <div class="mb-3">
                <label for="studentId" class="form-label">Student</label>
                <select name="studentId" class="form-control" required>
                    <option value="">-- Select Student --</option>
                    <?php while ($student = mysqli_fetch_assoc($students)) { ?>
                        <option value="<?= $student['id'] ?>" <?= ($student['id'] == $row['student_id']) ? 'selected' : '' ?>>
                            <?= $student['name'] ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="mb-3">
                <label for="loanDate" class="form-label">Loan Date</label>
                <input type="date" name="loanDate" class="form-control" value="<?php echo $row['loan_date']; ?>" required>
            </div>

            <div class="mb-3">
                <label for="returnDate" class="form-label">Return Date</label>
                <input type="date" name="returnDate" class="form-control" value="<?php echo $row['return_date']; ?>" required>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Update</button>
            <a href="manage_loan.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="./assets/bundle.min.js"></script>
</body>
</html>
