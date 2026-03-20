<?php
$conn = mysqli_connect("localhost","root","","DB_NAME_HERE");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>