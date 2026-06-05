<?php
session_start();
include 'config.php';
include 'lang.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms of Service - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php"><?php echo $lang['home']; ?></a>
        <a href="services.php"><?php echo $lang['services']; ?></a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php"><?php echo $lang['dashboard']; ?></a>
            <a href="logout.php"><?php echo $lang['logout']; ?></a>
        <?php else: ?>
            <a href="login.php"><?php echo $lang['login']; ?></a>
            <a href="register.php"><?php echo $lang['register']; ?></a>
        <?php endif; ?>
    </div>
    <div class="nav-right">
        <?php include 'language_switcher.php'; ?>
        <a href="add_service.php" class="btn-green">
            <?php echo $lang['start_selling']; ?>
        </a>
    </div>
</nav>

<div style="max-width:800px; margin:60px auto; padding:0 24px;">

    <h1 style="color:#A44A3F; margin-bottom:16px;">Terms of Service</h1>
    <p style="color:#7a6652; margin-bottom:32px; font-size:0.9rem;">
        Last updated: <?php echo date('F Y'); ?>
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">1. Acceptance of Terms</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        By accessing and using SkillsConnect, you agree to be bound by these 
        Terms of Service. If you do not agree to these terms, please do not 
        use our platform.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">2. User Accounts</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        You are responsible for maintaining the confidentiality of your account 
        credentials and for all activities that occur under your account. You 
        must be at least 18 years old to use this platform.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">3. Services and Bookings</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        SkillsConnect facilitates connections between service providers and 
        clients. We are not responsible for the quality of services provided 
        by third-party users on our platform.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">4. Payments</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        All payments are processed securely through PayFast. SkillsConnect 
        does not store your payment information. Refunds are subject to our 
        Purchase Protection policy.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">5. Prohibited Conduct</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        Users may not engage in fraudulent activities, harassment, or any 
        conduct that violates applicable laws. SkillsConnect reserves the 
        right to terminate accounts that violate these terms.
    </p>

</div>

<footer class="footer">
    <div class="footer-content">
        <div class="footer-brand">
            <span class="footer-logo">SkillsConnect</span>
            <p>&copy; <?php echo date('Y'); ?> SkillsConnect. Crafted with heritage and care. All Rights Reserved.</p>
        </div>
        <div class="footer-links">
            <a href="about.php">About Us</a>
            <a href="terms.php">Terms of Service</a>
            <a href="privacy.php">Privacy Policy</a>
            <a href="contact.php">Contact Support</a>
        </div>
    </div>
</footer>

</body>
</html>