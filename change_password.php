<?php
session_start();
include('database.php');

$success = "";
$error = "";



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);
    $student_id = $_SESSION['user_id'];

    if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
        $error = "All fields are required.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } else {
        // Fetch current password from DB
        $stmt = $conn->prepare("SELECT password FROM signup WHERE id = ?");
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $stmt->bind_result($db_password);
        $stmt->fetch();
        $stmt->close();

        if ($db_password !== $current_password) {
            $error = "Current password is incorrect.";
        } else {
            // Update password
            $stmt = $conn->prepare("UPDATE signup SET password = ? WHERE id = ?");
            $stmt->bind_param("ss", $new_password, $student_id);
            if ($stmt->execute()) {
                $success = "Password changed successfully.";
            } else {
                $error = "Failed to update password.";
            }
            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./assets/bootstrap.min.css" rel="stylesheet">
    <title>Dashboard</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <button class="navbar-toggler me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
      <span class="navbar-toggler-icon"></span>
    </button>
    <a class="navbar-brand text-uppercase fw-bold me-auto" href="#">STMU Library</a>
    <div class="collapse navbar-collapse" id="navbarScroll">
      <form class="d-flex ms-auto" role="search" method="GET" action="">
        <div class="input-group my-3 my-lg-0">
          <input type="text" class="form-control" name="search" placeholder="Search...">
          <button class="btn btn-outline-secondary btn-primary text-white" type="submit">
            <i class="fa-solid fa-magnifying-glass"></i>
          </button>
        </div>
      </form>
      <ul class="navbar-nav my-2 my-lg-0 navbar-nav-scroll">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <img src="me.jpeg" class="user-icon"> Admin
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
            <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<div class="offcanvas offcanvas-start bg-dark text-white sidebar-nav" tabindex="-1" id="offcanvasExample">
  <div class="offcanvas-body">
    <ul class="navbar-nav">
      <li class="nav-item">
        <div class="text-secondary small text-uppercase fw-bold">Core</div>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
      </li>
      <hr>
      <li class="nav-item">
        <div class="text-secondary small text-uppercase fw-bold">Inventory</div>
      </li>
      <li class="nav-item">
        <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#booksMgmt">
          <i class="fa-solid fa-book me-2"></i>Books Management
          <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
        </a>
        <div class="collapse" id="booksMgmt">
          <ul class="navbar-nav ps-3">
            <li><a href="add_book.php" class="nav-link"><i class="fa-solid fa-plus me-2"></i>Add New</a></li>
            <li><a href="manage_book.php" class="nav-link"><i class="fa-solid fa-list me-2"></i>Manage All</a></li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#StudentsMgmt">
          <i class="fa-solid fa-users me-2"></i>Students Management
          <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
        </a>
        <div class="collapse" id="StudentsMgmt">
          <ul class="navbar-nav ps-3">
            <li><a href="add_student.php" class="nav-link"><i class="fa-solid fa-plus me-2"></i>Add New</a></li>
            <li><a href="manage_student.php" class="nav-link"><i class="fa-solid fa-list me-2"></i>Manage All</a></li>
          </ul>
        </div>
      </li>
      <hr>
      <li class="nav-item">
        <div class="text-secondary small text-uppercase fw-bold">Business</div>
      </li>
      <li class="nav-item">
        <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#BookLoan">
          <i class="fa-solid fa-landmark me-2"></i>Books Loan
          <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
        </a>
        <div class="collapse" id="BookLoan">
          <ul class="navbar-nav ps-3">
            <li><a href="new_loan.php" class="nav-link"><i class="fa-solid fa-plus me-2"></i>Add New</a></li>
            <li><a href="manage_loan.php" class="nav-link"><i class="fa-solid fa-list me-2"></i>Manage All</a></li>
          </ul>
        </div>
      </li>
      <li class="nav-item">
        <a class="nav-link sidebar-link" data-bs-toggle="collapse" href="#subscritionn">
          <i class="fa-solid fa-rupee-sign me-2"></i>Subscription
          <span class="right-icon float-end"><i class="fa-solid fa-chevron-down"></i></span>
        </a>
        <div class="collapse" id="subscritionn">
          <ul class="navbar-nav ps-3">
            <li><a href="add_plan.php" class="nav-link"><i class="fa-solid fa-plus me-2"></i>Plans</a></li>
            <li><a href="purchase-history.php" class="nav-link"><i class="fa-solid fa-list me-2"></i>Purchase History</a></li>
          </ul>
        </div>
      </li>
      <hr>
      <li class="nav-item">
        <a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
      </li>
    </ul>
  </div>
</div>

    <div class="container mt-5 ">
        <div class="card mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h4 class="card-title text-center">Change Password</h4>

                <?php if (!empty($success)) echo "<div class='alert alert-success'>$success</div>"; ?>
                <?php if (!empty($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="new_password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="confirm_password">
                    </div>
                    <div class="text-center">
                        <button type="submit" name="change_password" class="btn btn-warning">Update Password</button>
                    </div>
                </form>
                <div class="text-center mt-3">
                    <a href="dashboard.php" class="btn btn-link">Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
<script src="./assets/bundle.min.js"></script>
<script src="./assets/fontawsom.js" crossorigin="anonymous"></script>
</body>
</html>
