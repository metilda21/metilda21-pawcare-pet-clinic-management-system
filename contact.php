<?php
include("includes/db.php");

if(isset($_POST['send'])){

$name=$_POST['name'];
$email=$_POST['email'];
$subject=$_POST['subject'];
$message=$_POST['message'];

$sql="INSERT INTO contact_messages(name,email,subject,message)
VALUES('$name','$email','$subject','$message')";

if(mysqli_query($conn,$sql)){
echo "<script>alert('Message Sent Successfully!');</script>";
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us | PawCare</title>

<link rel="stylesheet" href="css/contact.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>
<body>

<header>

<h1>🐾 PawCare Pet Clinic</h1>

<nav>

<a href="index.php">Home</a>
<a href="services.php">Services</a>
<a href="doctors.php">Doctors</a>
<a href="gallery.php">Gallery</a>
<a href="contact.php">Contact</a>

</nav>

</header>

<section class="contact">

<div class="contact-info">

<h2>Contact Information</h2>

<p><i class="fas fa-map-marker-alt"></i>
123 Anna Nagar, Madurai, Tamil Nadu
</p>

<p><i class="fas fa-phone"></i>
+91 98765 43210
</p>

<p><i class="fas fa-envelope"></i>
pawcareclinic@gmail.com
</p>

<p><i class="fas fa-clock"></i>
Mon - Sun : 8:00 AM - 8:00 PM
</p>

</div>

<div class="contact-form">

<h2>Send a Message</h2>

<form method="POST">

<input type="text" name="name" placeholder="Your Name" required>

<input type="email" name="email" placeholder="Your Email" required>

<input type="text" name="subject" placeholder="Subject" required>

<textarea name="message" rows="6"
placeholder="Your Message" required></textarea>

<button type="submit" name="send">
Send Message
</button>
</form>

</div>

</section>

<section class="map">

<iframe
src="https://www.google.com/maps?q=Madurai&output=embed"
allowfullscreen=""
loading="lazy">
</iframe>

</section>

<footer>

<p>© 2026 PawCare Pet Clinic. All Rights Reserved.</p>

</footer>

</body>
</html>