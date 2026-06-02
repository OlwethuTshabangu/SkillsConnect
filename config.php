<?php
$conn = mysqli_connect(
    "sql312.infinityfree.com",   
    "if0_42069145",              
    "vVe1h3FsA5D",               
    "if0_42069145_skillsconnect" 
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
