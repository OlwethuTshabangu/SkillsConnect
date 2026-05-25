<?php
session_start();

// Redirect straight to dashboard after successful payment
header("Location: dashboard.php?payment=success");
exit();
?>