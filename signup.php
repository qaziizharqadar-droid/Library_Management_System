<?php
session_start();
include('database.php');

$errors = ""; // ✅ use as string for error messages

if (isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['signup'])) {
    $name = trim($_POST['name']);
    $student_id = trim($_POST['student_id']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ 1. Validation
    if (empty($name) || empty($student_id) || empty($email) || empty($password)) {
        $errors .= "All fields are required.<br>";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors .= "Invalid email format.<br>";
    }

    // ✅ 2. Check for existing email
    $checkEmail = "SELECT id FROM signup WHERE email = ?";
    $stmt = $conn->prepare($checkEmail);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $errors .= "Email already exists.<br>";
    }
    $stmt->close();

    // ✅ 3. Insert into DB if no errors
    if (empty($errors)) {
        

        $insert = "INSERT INTO signup (name, student_id, email, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($insert);
        $stmt->bind_param("ssss", $name, $student_id, $email, $password);

        if ($stmt->execute()) {
            // Redirect to login with success message
            header("Location: login.php?signup=success");
            exit();
        } else {
            $errors .= "Failed to register. Please try again.<br>";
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
    <link href="./assets/bootstrap.min.css" rel="stylesheet">
    <title>Signup - STMU Library</title>
    <link rel="stylesheet" href="./assets/style.css">
</head>
<body style="background: #232629;">
    <div class="container d-flex align-items-center justify-content-center vh-100">
        <div class="row">
            <div class="col-md-12 login-form">
                <div class="card mb-3" style="max-width: 900px">
                    <div class="row g-0">
                        <div class="col-md-5">
                            <img src="me4.jpg" class="img-fluid rounded-start" alt="Signup Image">
                        </div>
                        <div class="col-md-7">
                            <div class="card-body">
                                <h1 class="card-title text-uppercase fw-bold text-center">STMU Library</h1>
                                <p class="card-text text-center fw-bold">Signup</p>

                                <!-- Show errors -->
                                
                                    
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php echo $errors; ?>
    </div>
<?php endif; ?>


                                

                                <!-- Signup Form -->
                                <form action="./signup.php" method="post">
                                    <div class="mb-3">
                                        <label for="name" class="form-label fw-bold">Full Name</label>
                                        <input type="text" class="form-control" name="name" id="name">
                                    </div>
                                    <div class="mb-3">
                                        <label for="student_id" class="form-label fw-bold">Student ID</label>
                                        <input type="text" class="form-control" name="student_id" id="student_id">
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-bold">Email</label>
                                        <input type="email" class="form-control" name="email" id="email">
                                    </div>
                                    <div class="mb-3">
                                        <label for="password" class="form-label fw-bold">Password</label>
                                        <input type="password" class="form-control" name="password" id="password">
                                    </div>
                                    <div class="d-flex justify-content-center">
                                        <button type="submit" name="signup" class="btn btn-primary">Signup</button>
                                    </div>
                                </form>
                                <hr>
                                <a href="login.php" class="card-link link-underline-light">Already have an account? Login</a>
                                <!-- Form End -->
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
