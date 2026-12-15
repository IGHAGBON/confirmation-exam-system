<?php

session_start();

require_once "../config/database.php";

// Redirect if already logged in
if(isset($_SESSION['admin'])){

    header("Location: dashboard.php");
    exit();

}

$message = "";

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username=? LIMIT 1";

    $stmt = mysqli_prepare($conn,$sql);

    mysqli_stmt_bind_param(
        $stmt,
        "s",
        $username
    );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result)==1){

        $admin = mysqli_fetch_assoc($result);

        if(password_verify($password,$admin['password'])){

            $_SESSION['admin'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];

            header("Location: dashboard.php");
            exit();

        }else{

            $message = "Incorrect password.";

        }

    }else{

        $message = "Administrator account not found.";

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1.0">

<title>

Administrator Login

</title>

<link rel="stylesheet"
href="../css/admin.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="login-container">

<div class="login-card">

<div class="logo">

<i class="fa-solid fa-user-shield"></i>

<h2>

Administrator Login

</h2>

</div>

<p>

Confirmation Examination Management System

</p>

<?php if($message!=""){ ?>

<div class="alert">

<?php echo htmlspecialchars($message); ?>

</div>

<?php } ?>

<form method="POST">

<div class="form-group">

<label>

Username

</label>

<input
type="text"
name="username"
placeholder="Enter Username"
required>

</div>

<div class="form-group">

<label>

Password

</label>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

</div>

<button
type="submit"
name="login">

<i class="fa-solid fa-right-to-bracket"></i>

Login

</button>

</form>

<div class="footer">

<a href="../index.php">

<i class="fa-solid fa-arrow-left"></i>

Candidate Login

</a>

</div>

</div>

</div>

</body>

</html>