<?php
include('database.php');
session_start();


?>
<?php

// Fetch book record
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM students WHERE id = $id";
    $result = mysqli_query($conn, $query);
    if (!$result || mysqli_num_rows($result) == 0) {
        die("Book not found.");
    } else {
        $row = mysqli_fetch_assoc($result);
    }
}

// Handle update
if (isset($_POST['update_student'])) {
    $id = intval($_POST['id']);
    $name = $_POST['name'];
    $phoneNo = $_POST['phone_no'];
    $Email = $_POST['email'];
    $address = $_POST['address'];
    

    $query = "UPDATE students SET 
                id = '$id', 
                name = '$name', 
                phone_no = '$phoneNo', 
                email = '$Email', 
                address = '$address' 
              WHERE id = $id";

    $result = mysqli_query($conn, $query);
    if (!$result) {
die("Query failed: " . mysqli_error($conn));
}
else{
header("location:manage_student.php");
}
} 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="./assets/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Student Details</h2>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Phone No</label>
                <input type="text" name="phone_no" class="form-control" value="<?php echo $row['phone_no']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" class="form-control" value="<?php echo $row['address']; ?>" required>
            </div>

            <button type="submit" name="update_student" class="btn btn-primary">Update Student</button>
            <a href="manage_student.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="./assets/bundle.min.js"></script>
</body>
</html>
