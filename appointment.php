<?php
session_start();
include("includes/db.php");

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['book'])){

    $user_id = $_SESSION['id'];
    $owner_name = $_POST['owner_name'];
    $pet_name = $_POST['pet_name'];
    $pet_type = $_POST['pet_type'];
    $breed = $_POST['breed'];
    $age = $_POST['age'];
    $service = $_POST['service'];
    $doctor = $_POST['doctor'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO appointments
    (user_id,owner_name,pet_name,pet_type,breed,age,service,doctor,appointment_date,appointment_time,notes)
    VALUES
    ('$user_id','$owner_name','$pet_name','$pet_type','$breed','$age','$service','$doctor','$appointment_date','$appointment_time','$notes')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Appointment Booked Successfully!');</script>";
    }else{
        echo "<script>alert('Something went wrong!');</script>";
    }

}
?>
<!DOCTYPE html>
<html>
<head>

<title>Book Appointment</title>

<link rel="stylesheet" href="css/appointment.css">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

</head>

<body>

<div class="container">

<h2>Book Appointment</h2>

<form method="POST">

<input type="text"
name="owner_name"
placeholder="Owner Name"
required>

<input type="text"
name="pet_name"
placeholder="Pet Name"
required>

<select name="pet_type" required>

<option value="">Select Pet</option>

<option>Dog</option>

<option>Cat</option>

<option>Bird</option>

<option>Rabbit</option>

<option>Other</option>

</select>

<input type="text"
name="breed"
placeholder="Breed">

<input type="number"
name="age"
placeholder="Pet Age">

<select name="service">

<option>General Check-up</option>

<option>Vaccination</option>

<option>Pet Grooming</option>

<option>Surgery</option>

<option>Dental Care</option>

<option>Emergency Care</option>

</select>

<select name="doctor">

<option>Dr. Sarah Johnson</option>

<option>Dr. Michael Brown</option>

<option>Dr. Emily Wilson</option>

</select>

<input type="date"
name="appointment_date"
required>

<input type="time"
name="appointment_time"
required>

<textarea
name="notes"
placeholder="Additional Notes"></textarea>

<button
type="submit"
name="book">
Book Appointment
</button>

</form>

</div>

</body>
</html>