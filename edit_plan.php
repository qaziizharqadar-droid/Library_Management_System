<?php
// edit_plan.php
include('database.php');
session_start();



$row = null; // Initialize

// Fetch the plan for editing
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM subscription_plans WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        die("⚠️ Plan not found.");
    }
}

// Handle the update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_plan'])) {
    $id = intval($_POST['id']);
    $title = $_POST['title'];
    $amount = $_POST['amount'];
    $duration = $_POST['duration'];

    $update_query = "UPDATE subscription_plans SET 
                        title = '$title', 
                        amount = '$amount', 
                        duration = '$duration'
                    WHERE id = $id";

    $result = mysqli_query($conn, $update_query);
    if (!$result) {
        die("❌ Update failed: " . mysqli_error($conn));
    } else {
        header("Location: add_plan.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Subscription Plan</title>
    <link href="./assets/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Subscription Plan</h2>

        <?php if ($row): ?>
        <form method="POST" action="edit_plan.php?id=<?php echo $row['id']; ?>">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($row['title']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label">Amount</label>
                <input type="number" name="amount" class="form-control" value="<?php echo htmlspecialchars($row['amount']); ?>" required>
            </div>

            <div class="mb-3">
                <label for="duration" class="form-label">Duration</label>
                <input type="text" name="duration" class="form-control" value="<?php echo htmlspecialchars($row['duration']); ?>" required>
            </div>

            <button type="submit" name="update_plan" class="btn btn-primary">Update Plan</button>
            <a href="manage_book.php" class="btn btn-secondary">Cancel</a>
        </form>
        <?php else: ?>
            <div class="alert alert-danger">No data found to edit.</div>
        <?php endif; ?>
    </div>

    <script src="./assets/bundle.min.js"></script>
</body>
</html>
