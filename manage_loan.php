<?php 
session_start();





$server_name="localhost";
$username="root";
$pass="";
$database="lms";
$conn= mysqli_connect($server_name,$username,$pass,$database);

if($conn->connect_error){
    die("connection failed:");
}

 ?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./assets/bootstrap.min.css" rel="stylesheet" >
    <title>Dashboard</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body>
    <!----Top navebar start---->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <!---offcanvas tigger-->
<button class="navbar-toggler me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasExample" aria-controls="offcanvasExample">
<span class="navbar-toggler-icon"></span>
</button>
    <a class="navbar-brand text-uppercase fw-bold text-uppercase me-auto" href="#">STMU Library</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarScroll">
   
      <form class="d-flex ms-auto" role="search">
        <div class="input-group my-3 my-lg-0">
  <input type="text" class="form-control" placeholder="search..." aria-label="Recipient’s username" aria-describedby="button-addon2">
  <button class="btn btn-outline-secondary btn-primary text-white" type="button" id="button-addon2">
    <i class="fa-solid fa-magnifying-glass"></i>
  </button>
</div>
      </form>
         <ul class="navbar-nav  my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
       
       
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="me.jpeg" class="user-icon">
            Admin
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#">My Profile</a></li>
            <li><a class="dropdown-item" href="#">Change Password</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
          </ul>
        </li>
        
      </ul>
    </div>
  </div>
</nav>
    <!----offcanvas---->
   

<div class="offcanvas offcanvas-start bg-dark text-white sidebar-nav" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
  
  <div class="offcanvas-body">
    <ul class="navbar-nav">
         <li class="nav-item">
          <div class="text-secondary small text-uppercase fw-bold">core</div>
        </li>


        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="dashboard.php"><i class="fa-solid fa-gauge me-2"></i>Dashboard</a>
        </li>
        <li class="nav-item my-0">
          <hr/>
          </li>

          <li class="nav-item">
          <div class="text-secondary small text-uppercase fw-bold">Inventory</div>
        </li>
        </li>
        <li class="nav-item">
           <a class="nav-link sidebar-link " data-bs-toggle="collapse" href="#booksMgmt" role="button" aria-expanded="false" aria-controls="booksMgmt"><i class="fa-solid fa-book me-2"></i>
    Books Management
    <span class="right-icon float-end"><i class="fa-solid fa-chevron-down "></i></span>
  </a>

  <div class="collapse" id="booksMgmt">
  <div>
    <ul class="navbar-nav ps-3">
        <li>
            <a href="add_book.php" class="nav-link "><i class="fa-solid fa-plus me-2"></i>Add New</a>
        </li>
        <li>
            <a href="manage_book.php" class="nav-link "><i class="fa-solid fa-list me-2"></i>Manage All</a>
        </li>
    </ul>
    
  </div>
</div>


        </li>

        <li class="nav-item">
           <a class="nav-link sidebar-link " data-bs-toggle="collapse" href="#StudentsMgmt" role="button" aria-expanded="false" aria-controls="StudentsMgmt"><i class="fa-solid fa-users me-2"></i>
    Students Management
    <span class="right-icon float-end"><i class="fa-solid fa-chevron-down "></i></span>
  </a>

  <div class="collapse" id="StudentsMgmt">
  <div>
    <ul class="navbar-nav ps-3">
        <li>
            <a href="add_student.php" class="nav-link "><i class="fa-solid fa-plus me-2"></i>Add New</a>
        </li>
        <li>
            <a href="manage_student.php" class="nav-link "><i class="fa-solid fa-list me-2"></i>Manage All</a>
        </li>
    </ul>
    
  </div>
</div>


        </li>
         <li class="nav-item my-0">
          <hr/>
          </li>

          <li class="nav-item">
          <div class="text-secondary small text-uppercase fw-bold">Business</div>
        </li>

             <li class="nav-item">
           <a class="nav-link sidebar-link " data-bs-toggle="collapse" href="#BookLoan" role="button" aria-expanded="false" aria-controls="BookLoan"><i class="fa-solid fa-landmark me-2"></i></i>
    Books Loan
    <span class="right-icon float-end"><i class="fa-solid fa-chevron-down "></i></span>
  </a>

  <div class="collapse" id="BookLoan">
  <div>
    <ul class="navbar-nav ps-3">
        <li>
            <a href="new_loan.php" class="nav-link "><i class="fa-solid fa-plus me-2"></i>Add New</a>
        </li>
        <li>
            <a href="manage_loan.php" class="nav-link "><i class="fa-solid fa-list me-2"></i>Manage All</a>
        </li>
    </ul>
    
  </div>
</div>


        </li>

        <li class="nav-item">
           <a class="nav-link sidebar-link " data-bs-toggle="collapse" href="#subscritionn" role="button" aria-expanded="false" aria-controls="subscritionn"><i class="fa-solid fa-rupee-sign me-2"></i></i>
    Subscription
    <span class="right-icon float-end"><i class="fa-solid fa-chevron-down "></i></span>
  </a>

  <div class="collapse" id="subscritionn">
  <div>
    <ul class="navbar-nav ps-3">
        <li>
            <a href="add_plan.php" class="nav-link "><i class="fa-solid fa-plus me-2"></i>Plans</a>
        </li>
        <li>
            <a href="purchase-history.php" class="nav-link "><i class="fa-solid fa-list me-2"></i>Purchase History</a>
        </li>
    </ul>
    
  </div>
</div>


        </li>

        <li class="nav-item my-0">
          <hr/>
          </li>

         <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</a>
        </li>


  </div>
</div>
    <!----Top navebar end---->


    <!---Main contant Start-->
    <main class="mt-1 pt-3">
        <div class="container-fruid">
            <div class="row dashboard-counts">
                <div class="col-md-12 text-center">
                    <h4 class=" fw-bold text-uppercase" >Manage Book Loan</h4>
                    </div>

                    <div class="col-md-12">
                        <div class="card">
  <h5 class="card-header">All Loans</h5>
  
          <table class="table">
  <thead class="table-dark">
    <tr>
      <th scope="col">#</th>
      <th scope="col">Book Name</th>
      <th scope="col">Student Name</th>
      <th scope="col">Loan Date</th>
      <th scope="col">Return Date</th> Date</th>
      <th scope="col">Status</th>
      <th scope="col">Update</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody><?php
date_default_timezone_set('Asia/Karachi'); // adjust timezone if needed
$today = date('Y-m-d');

$query = "
    SELECT bl.id, b.title AS book_title, s.name AS student_name, 
           bl.loan_date, bl.return_date, bl.is_return
    FROM book_loans bl
    JOIN books b ON bl.book_id = b.book_id
    JOIN students s ON bl.student_id = s.id
";


$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        $returnDate = $row['return_date'];
        $loanID = $row['id'];

        // Determine the status
        if ($today < $returnDate) {
            $status = "Active";
            $badge = "success";
            $is_return = 1;
        } elseif ($today == $returnDate) {
            $status = "Due Today";
            $badge = "warning";
            $is_return = 1;
        } else {
            $status = "Expired";
            $badge = "danger";
            $is_return = 0;
        }

        // Update the is_return in DB (optional - only if you want to store it)
        mysqli_query($conn, "UPDATE book_loans SET is_return = '$is_return' WHERE id = '$loanID'");

        // Display row
?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['book_title']; ?></td>
    <td><?php echo $row['student_name']; ?></td>
    <td><?php echo $row['loan_date']; ?></td>
    <td><?php echo $row['return_date']; ?></td>
    <td><span class="badge bg-<?php echo $badge; ?>"><?php echo $status; ?></span></td>
    <td>
        <a href="edit_loan.php?id=<?php echo $row['id']; ?>" class="btn btn-success btn-sm">Edit</a>
    </td>
    <td>
        <a href="delete_loan.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
<?php
    }
}
?>


  </tbody>
</table>

  </div>
</div>
                    </div>


                </div>
            </div>



        </div>
    

    </main>


    <!---Main contant end-->













   <script src="./assets/bundle.min.js" ></script>
<script src="./assets/fontawsom.js" crossorigin="anonymous"></script>
</body>
</html>