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
    <title>Privacy Policy - SkillsConnect</title>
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

    <h1 style="color:#A44A3F; margin-bottom:16px;">Privacy Policy</h1>
    <p style="color:#7a6652; margin-bottom:32px; font-size:0.9rem;">
        Last updated: <?php echo date('F Y'); ?>
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">1. Information We Collect</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        We collect information you provide when registering, including your name, 
        email address and password. We also collect booking and service information 
        when you use our platform.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">2. How We Use Your Information</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        Your information is used to provide and improve our services, process 
        bookings and payments, and communicate with you about your account.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">3. Data Security</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        We take reasonable measures to protect your personal information. 
        Passwords are stored securely and payment information is handled 
        entirely by PayFast.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">4. Cookies</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        SkillsConnect uses session cookies to maintain your login state. 
        These cookies are deleted when you log out or close your browser.
    </p>

    <h2 style="color:#432818; margin-bottom:12px;">5. Contact Us</h2>
    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        If you have questions about this privacy policy please contact us 
        through our <a href="contact.php" style="color:#A44A3F;">Contact Support</a> page.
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