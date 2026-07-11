<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

include("../includes/db.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE appointments SET status='Approved' WHERE id='$id'");

header("Location: appointment.php");
exit();
?>