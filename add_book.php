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







<?php 


if(isset($_POST['pubName'])){
  $title=$_POST['title'];
  $author=$_POST['author'];
  $publication_year=$_POST['publication_year'];
  $isbn=$_POST['isbn'];
  $category_id=$_POST['category_id'];
  $datetime= date("y-m-d H:i:s");
  $sql="insert into books(title,author,publication_year,isbn,category_id,created_at) Values('$title','$author','$publication_year','$isbn','$category_id', '$datetime') ";
  
  $result=mysqli_query($conn,$sql);
 header("location: manage_book.php");
}
function getcategories($conn){
  $sql = "select id,name from categories";
  $result= $conn->query($sql);
  return $result;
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
                    <h4 class=" fw-bold text-uppercase" >Add Book</h4>
                    </div>

                    <div class="col-md-12">
                        <div class="card">
  <h5 class="card-header">Fill The Form</h5>
  <form class="p-3" method="post" action="">
  <div class="row">
    <div class="col-md-6 mb-3">
      <label for="bookName" class="form-label">title</label>
      <input type="text" name="title" class="form-control" id="bookName" required>
    </div>
    <div class="col-md-6 mb-3">
      <label for="authorName" class="form-label">Author Name</label>
      <input type="text" name="author" class="form-control" id="authorName" required>
    </div>
    <div class="col-md-6 mb-3">
      <label for="isbnNumber" class="form-label">ISBN Number</label>
      <input type="text" name="isbn" class="form-control" id="isbnNumber" required>
    </div>
    
    <div class="col-md-6 mb-3">
      <label for="publisherName" class="form-label">Publisher Year</label>
      <input type="text" name="publication_year" class="form-control" id="publisherName" required>
    </div>
    <div class="col-md-12 mb-3">
      <label for="category_id" class="form-label">Category</label>
      <select name="category_id" class="form-control" id="category">
        <option value="">Please Select</option>
        <option value="medical">MEDICAL</option>
        <option value="computing">COMPUTING</option>
        <option value="law">LAW</option>
      </select>
    </div>
  </div>
  <button name="pubName" type="submit" class="btn btn-success">Submit</button>
  <button type="reset" class="btn btn-secondary">Cancle</button>
</form>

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