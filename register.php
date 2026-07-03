<?php

include 'db.php';

if(isset($_POST['register']))
{
    $name = $_POST['name'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        echo "<script>alert('Passwords do not match!');</script>";
    }
    else
    {
        // Check if email already exists
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = $conn->query($check);

        if($result->num_rows > 0)
        {
            echo "<script>alert('Email already registered!');</script>";
        }
        else
        {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users
            (name, age, dob, gender, phone, email, address, password)
            VALUES
            ('$name','$age','$dob','$gender','$phone','$email','$address','$hashedPassword')";

            if($conn->query($sql))
            {
                echo "<script>
                        alert('Registration Successful!');
                        window.location='login.php';
                      </script>";
            }
            else
            {
                echo "<script>alert('Registration Failed!');</script>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register - FitnessHub</title>

<link rel="stylesheet" href="style.css">

</head>

<body class="register-body">

<div class="register-container">

<h1>Create Account</h1>

<form method="POST">

<div class="input-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="input-group">
<label>Age</label>
<input type="number" name="age" required>
</div>

<div class="input-group">
<label>Date of Birth</label>
<input type="date" name="dob" required>
</div>

<div class="input-group">
<label>Gender</label>

<select name="gender" required>

<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>

</select>

</div>

<div class="input-group">
<label>Phone Number</label>
<input type="tel" name="phone" required>
</div>

<div class="input-group">
<label>Email Address</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Address</label>
<textarea name="address" rows="3" required></textarea>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<div class="input-group">
<label>Confirm Password</label>
<input type="password" name="confirm_password" required>
</div>

<button
type="submit"
name="register"
class="register-btn">

Create Account

</button>

<p class="login-link">

Already have an account?

<a href="login.php">

Login Here

</a>

</p>

</form>

</div>

</body>

</html>