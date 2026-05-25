<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Successful - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
    </div>
</nav>

<div class="booking-wrapper">
    <div class="success-box">
        <h3>Payment Successful!</h3>
        <p>Thank you for your payment. Your booking has been confirmed.</p>
        <a href="services.php" class="btn-green" style="display:inline-block; margin-top:14px;">
            Browse More Services
        </a>
    </div>
</div>

<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

</body>
</html>