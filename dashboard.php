<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("includes/db.php");

$user_id = $_SESSION['id'];

// Total appointments
$total = mysqli_query($conn,"SELECT COUNT(*) AS total FROM appointments WHERE user_id='$user_id'");
$totalRow = mysqli_fetch_assoc($total);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<link rel="stylesheet" href="css/dashboard.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

</head>

<body>

<div class="sidebar">

<h2>🐾 PawCare</h2>

<a href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>

<a href="appointment.php"><i class="fas fa-calendar-plus"></i> Book Appointment</a>

<a href="myappointments.php"><i class="fas fa-calendar-check"></i> My Appointments</a>

<a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>

</div>

<div class="main">

<div class="topbar">

<h2>Welcome,
<?php echo $_SESSION['user']; ?> 👋</h2>

</div>

<div class="cards">

<div class="card">

<h3>Total Appointments</h3>

<h1><?php echo $totalRow['total']; ?></h1>

</div>

<div class="card">

<h3>Status</h3>

<h1>Active User</h1>

</div>

</div>

</div>

</body>
</html>