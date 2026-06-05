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
    <title>About Us - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php"><?php echo $lang['home']; ?></a>
        <a href="services.php"><?php echo $lang['services']; ?></a>
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="dashboard.php"><?php echo $lang['dashboard']; ?></a>
            <a href="profile.php"><?php echo $lang['profile']; ?></a>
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

    <h1 style="color:#A44A3F; margin-bottom:16px;">About SkillsConnect</h1>

    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        SkillsConnect is a Consumer-to-Consumer (C2C) skills exchange platform 
        that connects individuals within local communities. Our platform allows 
        people to offer their skills and services directly to others, creating 
        meaningful connections and economic opportunities.
    </p>

    <p style="color:#432818; line-height:1.8; margin-bottom:20px;">
        Whether you are a tutor, gardener, graphic designer, or hair braider — 
        SkillsConnect gives you the tools to share your expertise and grow your 
        client base within your community.
    </p>

    <h2 style="color:#A44A3F; margin-bottom:12px; margin-top:32px;">Our Mission</h2>
    <p style="color:#432818; line-height:1.8;">
        To empower individuals by providing a trusted platform where skills and 
        services can be exchanged easily, safely and affordably within local 
        communities across South Africa.
    </p>

    <h2 style="color:#A44A3F; margin-bottom:12px; margin-top:32px;">Our Values</h2>
    <ul style="color:#432818; line-height:2; padding-left:20px;">
        <li>Community first</li>
        <li>Trust and transparency</li>
        <li>Accessibility for all</li>
        <li>Support for local talent</li>
    </ul>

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