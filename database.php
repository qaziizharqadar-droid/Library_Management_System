<?php 
$server_name="localhost";
$username="root";
$pass="";
$database="lms";
$conn= mysqli_connect($server_name,$username,$pass,$database);

if($conn->connect_error){
    die("connection failed:");
}
 ?>