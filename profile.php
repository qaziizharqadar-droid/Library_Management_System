<?php
session_start();
include('database.php');

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$stmt = $conn->prepare("SELECT name, student_id, email, password FROM signup WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $student_id, $email, $password);
$stmt->fetch();
$stmt->close();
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
<body>
  <div class="container profile-box col-md-6">
    <h3 class="text-center mb-4">My Profile</h3>

    <div class="mb-3">
      <label class="form-label">Full Name</label>
      <input type="text" class="form-control" value="<?php echo htmlspecialchars($name); ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Student ID</label>
      <input type="text" class="form-control" value="<?php echo htmlspecialchars($student_id); ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" readonly>
    </div>

    <div class="mb-3">
      <label class="form-label">Password</label>
      <div class="input-group">
        <input type="password" class="form-control" id="passwordInput" value="<?php echo htmlspecialchars($password); ?>" readonly>
        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">Show</button>
      </div>
    </div>

    <div class="btn-group ">
      <a href="change_password.php" class="btn btn-warning ">Change Password</a>
      <a href="dashboard.php" class="btn btn-secondary ">Return to Dashboard</a>
    </div>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('passwordInput');
      const btn = input.nextElementSibling;

      if (input.type === "password") {
        input.type = "text";
        btn.innerText = "Hide";
      } else {
        input.type = "password";
        btn.innerText = "Show";
      }
    }
  </script>
<script src="./assets/bundle.min.js"></script>
<script src="./assets/fontawsom.js" crossorigin="anonymous"></script>
</body>
</html>
