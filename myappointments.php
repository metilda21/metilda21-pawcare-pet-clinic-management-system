<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include("includes/db.php");

$user_id=$_SESSION['id'];

$result=mysqli_query($conn,"SELECT * FROM appointments WHERE user_id='$user_id'");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Appointments</title>

<link rel="stylesheet" href="css/dashboard.css">

</head>

<body>

<div class="main">

<h2>My Appointments</h2>

<br>

<table border="1" cellpadding="10" cellspacing="0" width="100%">

<tr>
<th>Pet Name</th>
<th>Service</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['pet_name']; ?></td>

<td><?php echo $row['service']; ?></td>

<td><?php echo $row['doctor']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td><?php echo $row['appointment_time']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>