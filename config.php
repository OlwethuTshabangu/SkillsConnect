<?php
$conn = mysqli_connect(
    "localhost",   
    "root",              
    "",               
    "skillconnect" 
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>