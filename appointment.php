<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

$result = mysqli_query($conn, "SELECT * FROM appointments");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Appointments</title>

<link rel="stylesheet" href="../css/dashboard.css">

<style>
body{
    background:#f5f5f5;
    font-family:Arial, Helvetica, sans-serif;
}

.main{
    width:95%;
    margin:30px auto;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    margin-bottom:20px;
    color:#0f766e;
}

table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#0f766e;
    color:white;
    padding:12px;
}

table td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

.approve{
    background:#28a745;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.reject{
    background:#ffc107;
    color:black;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:#dc3545;
    color:white;
    padding:6px 10px;
    text-decoration:none;
    border-radius:5px;
}

.back{
    display:inline-block;
    margin-top:20px;
    background:#0f766e;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}
</style>

</head>

<body>

<div class="main">

<h2>🐾 Manage Appointments</h2>

<table>

<tr>
<th>ID</th>
<th>Owner</th>
<th>Pet</th>
<th>Service</th>
<th>Doctor</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['owner_name']; ?></td>

<td><?php echo $row['pet_name']; ?></td>

<td><?php echo $row['service']; ?></td>

<td><?php echo $row['doctor']; ?></td>

<td><?php echo $row['appointment_date']; ?></td>

<td><?php echo $row['appointment_time']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a class="approve"
href="approve.php?id=<?php echo $row['id']; ?>">
Approve
</a>

<a class="reject"
href="reject.php?id=<?php echo $row['id']; ?>">
Reject
</a>

<a class="delete"
href="delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Are you sure you want to delete this appointment?');">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

</div>

</body>
</html>