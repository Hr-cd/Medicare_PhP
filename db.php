<?php
$conn = mysqli_connect("localhost","root","","medicare_pharmacy_v2");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>