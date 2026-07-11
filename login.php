<?php
session_start();

include("../includes/db.php");

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple admin login
    if ($username == "admin" && $password == "admin123") {

        $_SESSION['admin'] = "Administrator";
        header("Location: dashboard.php");
        exit();

    } else {

        echo "<script>alert('Invalid Username or Password');</script>";

    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <link rel="stylesheet" href="../css/login.css">
</head>
<body>

<div class="container">

    <div class="register-box">

        <h2>Admin Login</h2>

        <form method="POST">

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" name="login">Login</button>

        </form>

    </div>

</div>

</body>
</html>