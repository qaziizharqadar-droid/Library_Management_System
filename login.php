<?php
session_start();
include('database.php');

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $error = "Please enter both email and password.";
    } else {
        $stmt = $conn->prepare("SELECT id, name, student_id, email,password FROM signup WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $student_id, $email_db, $password);
            $stmt->fetch();

            if ($password) {
                $_SESSION['user_id'] = $id;
                $_SESSION['username'] = $name;
                header("Location: dashboard.php");
                exit();
            } else {
                $error = "Incorrect password.";
            }
        } else {
            $error = "No account found with that email.";
        }

        $stmt->close();
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="./assets/bootstrap.min.css" rel="stylesheet" >
    <title>Login - STMU Library</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body style="background: #212529;">
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="row">
            <div class="col-md-12 login-form">
                <div class="card mb-3" style="max-width: 900px">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="me4.jpg" class="img-fluid rounded-start" alt="Login Image">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <h1 class="card-title text-uppercase fw-bold text-center">STMU Library</h1>
                                <p class="card-text text-center fw-bold">Login</p>

                                <!-- Show errors -->
                                <?php if (!empty($error)): ?>
                               <div class="alert alert-danger">
                                <?php echo $error; ?>
                              </div>
                                 <?php endif; ?>

                                <!-- Login Form -->
                                <form action="login.php" method="post">
  <div class="mb-3">
    <label for="email" class="form-label fw-bold">Email address</label>
    <input type="email" class="form-control" name="email" id="email" required>
  </div>

  <div class="mb-3">
    <label for="password" class="form-label fw-bold">Password</label>
    <input type="password" class="form-control" name="password" id="password" required>
  </div>

  <div class="d-flex justify-content-center">
    <button type="submit" name="login" class="btn btn-primary">Login</button>
  </div>
</form>

                                <hr>
                                <a href="forgot-password.php" class="card-link link-underline-light">Forgot Password</a>
                                <a href="signup.php" class="card-link link-underline-light ms-3">Signup</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="./assets/bundle.min.js"></script>
    <script src="./assets/fontawsom.js" crossorigin="anonymous"></script>
</body>
</html>
