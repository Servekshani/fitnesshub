<?php
session_start();
include 'db.php';

if(isset($_POST['login']))
{
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if($result->num_rows > 0)
    {
        $row = $result->fetch_assoc();

        if(password_verify($password, $row['password']))
        {
            $_SESSION['user'] = $row;

            header("Location: dashboard.php");
            exit();
        }
        else
        {
            echo "<script>alert('Incorrect Password!');</script>";
        }
    }
    else
    {
        echo "<script>alert('Email not registered!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>FitnessHub Login</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="login-body">

<div class="login-container">

<h1>FitnessHub Login</h1>

<form method="POST">

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" placeholder="Enter your email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" placeholder="Enter your password" required>
</div>

<button type="submit" name="login" class="login-btn">
Login
</button>

<p class="login-link">
Don't have an account?
<a href="register.php">Register Here</a>
</p>

</form>

</div>

</body>
</html>