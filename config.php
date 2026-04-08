<?php
$conn = new mysqli("localhost","root","password","healthcare");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}
?>
