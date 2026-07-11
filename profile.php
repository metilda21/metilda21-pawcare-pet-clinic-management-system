<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("includes/db.php");

$user_id = $_SESSION['id'];

$result = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>My Profile</title>
<link rel="stylesheet" href="css/dashboard.css">
<style>
.profile-card{
    width:500px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,.2);
}
.profile-card h2{
    color:#0f766e;
    margin-bottom:20px;
}
.profile-card p{
    font-size:18px;
    margin:15px 0;
}
.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    background:#0f766e;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="profile-card">

<h2>👤 My Profile</h2>

<p><strong>Name:</strong> <?php echo $user['fullname']; ?></p>

<p><strong>Email:</strong> <?php echo $user['email']; ?></p>

<p><strong>Phone:</strong> <?php echo $user['phone']; ?></p>

<a href="dashboard.php" class="back-btn">Back to Dashboard</a>

</div>

</body>
</html>