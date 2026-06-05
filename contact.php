<?php
session_start();
include 'config.php';
include 'lang.php';

$success = false;
$error   = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $email   = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill in all fields.";
    } else {
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Support - SkillsConnect</title>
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

<div style="max-width:600px; margin:60px auto; padding:0 24px;">

    <h1 style="color:#A44A3F; margin-bottom:8px;">Contact Support</h1>
    <p style="color:#7a6652; margin-bottom:32px;">
        Have a question or need help? Send us a message and we will get back to you.
    </p>

    <?php if ($success): ?>
        <div class="success-box">
            <h3>Message Sent!</h3>
            <p>Thank you for contacting us. We will get back to you shortly.</p>
            <a href="index.php" class="btn-green" style="display:inline-block; margin-top:12px;">
                Back to Home
            </a>
        </div>
    <?php else: ?>

        <?php if ($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="booking-form-card">
            <form method="POST" action="contact.php">

                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Your full name"
                    required
                >

                <label for="email" style="margin-top:16px;">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="your@email.com"
                    required
                >

                <label for="message" style="margin-top:16px;">Message</label>
                <textarea
                    id="message"
                    name="message"
                    class="project-notes"
                    placeholder="Describe your issue or question..."
                    required
                ></textarea>

                <button type="submit" class="btn-submit" style="margin-top:20px;">
                    Send Message &#8594;
                </button>

            </form>
        </div>

    <?php endif; ?>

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