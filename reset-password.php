<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./assets/bootstrap.min.css" rel="stylesheet" >
    <title>Dashboard</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body style="background: #212529;">
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="row">
            <div class="col-md-12 login-form">
                <div class="card mb-3" style="max-width: 900px">
  <div class="row g-0">
    <div class="col-md-5">
      <img src="me4.jpg" class="img-fluid rounded-start" alt="...">
    </div>
    <div class="col-md-7">
      <div class="card-body">
        <h1 class="card-title text-uppercase fw-bold text-center">STMU Library</h1>
        <p class="card-text text-center fw-bold">Change Password</p>

        <!------------Form----------->
        <form action="login.php">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label fw-bold">Reset Code</label>
    <input type="text" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label fw-bold">New Password</label>
    <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label fw-bold">Confirm Password</label>
    <input type="password" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
  </div>


  
  <div class="d-flex justify-content-center">
  <button type="submit" class="btn btn-primary " >submit</button>
</div>
</form>
<hr>
<a href="login.php" class="card-link link-underline-light">Login Now</a>
        <!------------Form end----------->

      </div>
    </div>
  </div>
</div>
            </div>
        </div>

    </div>
 


   <script src="./assets/bundle.min.js" ></script>
<script src="./assets/fontawsom.js" crossorigin="anonymous"></script>
</body>
</html>