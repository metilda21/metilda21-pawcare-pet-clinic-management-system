<?php
require_once "includes/db.php";
?>
<?php

include("includes/db.php");

if(isset($_POST['register'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);

    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){

        echo "<script>alert('Passwords do not match!');</script>";

    }else{

        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn,$check);

        if(mysqli_num_rows($result)>0){

            echo "<script>alert('Email already exists!');</script>";

        }else{

            $password = password_hash($password,PASSWORD_DEFAULT);

            $sql="INSERT INTO users(fullname,email,phone,password)
            VALUES('$fullname','$email','$phone','$password')";

            if(mysqli_query($conn,$sql)){

                echo "<script>
                alert('Registration Successful');
                window.location='login.php';
                </script>";

            }else{

                echo "<script>alert('Registration Failed');</script>";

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

<title>Register | PawCare</title>

<link rel="stylesheet" href="css/login.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="container">

    <div class="register-box">

        <h2>Create Account</h2>

        <form action="" method="POST">

            <input type="text"
            name="fullname"
            placeholder="Full Name"
            required>

            <input type="email"
            name="email"
            placeholder="Email Address"
            required>

            <input type="text"
            name="phone"
            placeholder="Phone Number"
            required>

            <input type="password"
            name="password"
            placeholder="Password"
            required>

            <input type="password"
            name="confirm_password"
            placeholder="Confirm Password"
            required>
            <button type="submit" name="register">

Register

</button>

        </form>

        <p>

            Already have an account?

            <a href="login.php">

                Login Here

            </a>

        </p>

    </div>

</div>

</body>
</html>