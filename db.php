<?php

$servername = "localhost";
$username = "root";
$password = "";
$database = "pawcare";

$conn = mysqli_connect($servername,$username,$password,$database);

if(!$conn){

die("Connection Failed");

}

?>
<?php

$conn = mysqli_connect("localhost","root","","pawcare");

if(!$conn){
    die("Connection Failed: " . mysqli_connect_error());
}

?>