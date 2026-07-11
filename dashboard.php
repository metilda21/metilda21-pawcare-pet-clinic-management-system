<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

$userQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$user = mysqli_fetch_assoc($userQuery);

$appQuery = mysqli_query($conn, "SELECT COUNT(*) AS total FROM appointments");
$app = mysqli_fetch_assoc($appQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    display:flex;
    background:#f4f4f4;
}

.sidebar{
    width:250px;
    height:100vh;
    background:#0f766e;
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-bottom:30px;
    text-align:center;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin:10px 0;
    border-radius:5px;
}

.sidebar a:hover{
    background:white;
    color:#0f766e;
}

.content{
    flex:1;
    padding:30px;
}

.cards{
    display:flex;
    gap:20px;
    margin-top:30px;
}

.card{
    background:white;
    padding:25px;
    flex:1;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
    text-align:center;
}

.card h3{
    color:#666;
}

.card h1{
    margin-top:15px;
    color:#0f766e;
}
</style>

</head>

<body>

<div class="sidebar">

<h2>🐾 PawCare</h2>

<a href="dashboard.php">
<i class="fas fa-home"></i> Dashboard
</a>

<a href="appointment.php">
<i class="fas fa-calendar-check"></i> Manage Appointments
</a>

<a href="users.php">
<i class="fas fa-users"></i> Manage Users
</a>

<a href="messages.php">
<i class="fas fa-envelope"></i> Messages
</a>

<a href="logout.php">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</div>

<div class="content">

<h1>Welcome Admin 👋</h1>

<div class="cards">

<div class="card">
<h3>Total Users</h3>
<h1><?php echo $user['total']; ?></h1>
</div>

<div class="card">
<h3>Total Appointments</h3>
<h1><?php echo $app['total']; ?></h1>
</div>

</div>

</div>

</body>
</html>