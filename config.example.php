<?php

$conn = mysqli_connect(
    "your_database_host",
    "your_database_username",
    "your_database_password",
    "your_database_name"
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>