<?php
session_start();
include('database.php');

if (isset($_POST['save'])) {
    $student = $_POST['student'];
    $plan = $_POST['plan'];
    $from = $_POST['from'];
    $to = $_POST['to'];

    // Sanitize and validate data (optional but recommended)

    $sql = "INSERT INTO subscription (student_id, plan_id, start_date, end_date) 
            VALUES ('$student', '$plan', '$from', '$to')";

    $result=mysqli_query($conn, $sql);
    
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

<main class="mt-1 pt-3">
  <div class="container-fluid">
    <div class="row dashboard-counts">
      <div class="col-md-12 text-center">
        <h4 class="fw-bold text-uppercase">Purchase History</h4>
      </div>
      <div class="col-md-12">
        <div class="card">
          <h5 class="card-header">Fill The Form</h5>
          <form class="p-3" method="post" action="purchase-history.php">
            <div class="row">
              <div class="col-md-3 mb-3">
  <label for="student" class="form-label">Student</label>
  <select class="form-control" id="student" name="student">
    <option value="">Select Student</option>
    <?php
    $students = mysqli_query($conn, "SELECT id, name FROM students");
    while ($s = mysqli_fetch_assoc($students)) {
        echo "<option value='{$s['id']}'>{$s['name']}</option>";
    }
    ?>
  </select>
</div>

<div class="col-md-3 mb-3">
  <label for="plan" class="form-label">Plan</label>
  <select class="form-control" id="plan" name="plan">
    <option value="">Select Plan</option>
    <?php
    $plans = mysqli_query($conn, "SELECT id, title FROM subscription_plans");
    while ($p = mysqli_fetch_assoc($plans)) {
        echo "<option value='{$p['id']}'>{$p['title']}</option>";
    }
    ?>
  </select>
</div>

              <div class="col-md-3 mb-3">
                <label class="form-label">From</label>
                <input type="date" class="form-control" name="from">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">To</label>
                <input type="date" class="form-control" name="to">
              </div>
              <div class="col-md-12 d-flex justify-content-end ">
  <button type="submit" name="save" class="btn btn-success">Save</button>
</div>


            </div>
          </form>

          <table class="table">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Plan</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php
             
             $query = "
  SELECT 
    s.*, 
    p.title AS plan_title, 
    st.name AS student_name 
  FROM 
    subscription s 
  INNER JOIN 
    subscription_plans p ON p.id = s.plan_id 
  INNER JOIN 
    students st ON st.id = s.student_id 
  ORDER BY 
    s.id ASC";
$result = mysqli_query($conn, $query);


  $count = 1;
  if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
          $status = (strtotime($row['end_date']) >= time()) ? 'Active' : 'Expired';
          $badge = $status == 'Active' ? 'bg-success' : 'bg-danger';
          echo "<tr>
                  <td>{$count}</td>
                  <td>{$row['student_name']}</td>
                  <td>{$row['plan_title']}</td>
                  <td>{$row['start_date']}</td>
                  <td>{$row['end_date']}</td>
                  <td><span class='badge {$badge}'>{$status}</span></td>
                </tr>";
          $count++;
      }
  } else {
      echo "<tr><td colspan='6' class='text-center'>No records found</td></tr>";
  }
  ?>
</tbody>

            </tbody>
          </table>

        </div>
      </div>
    </div>
  </div>
</main>

<script src="./assets/bundle.min.js"></script>
<script src="./assets/fontawsom.js" crossorigin="anonymous"></script>
</body>
</html>
