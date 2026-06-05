<?php
session_start();
include 'config.php';
include 'lang.php';

$error = "";

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Find user by email
    $sql    = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);
    $user   = mysqli_fetch_assoc($result);

    // Check if user exists and password matches
    if ($user && $password == $user['password']) {

        // Save user info in session
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name']    = $user['name'];
        $_SESSION['role']    = $user['role'];

        // Admin goes to admin panel, users go to dashboard
        if ($user['role'] == 'admin') {
            header("Location: admin/admin_dashboard.php");
            exit();
        } else {
            header("Location: dashboard.php");
            exit();
        }

    } else {
        // Wrong email or password
        $error = "Invalid email or password. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-body">

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php"><?php echo $lang['home']; ?></a>
        <a href="services.php"><?php echo $lang['services']; ?></a>
    </div>
    <div class="nav-right">
        <?php include 'language_switcher.php'; ?>
    </div>
</nav>

<div class="auth-wrapper">
    <div class="auth-card">

        <!-- LEFT PANEL -->
        <div class="auth-panel">
            <h2>SkillsConnect</h2>
            <p>Join our community of craftsmen, thinkers, and creators sharing skills.</p>
            <div class="panel-line"></div>
        </div>

        <!-- RIGHT FORM PANEL -->
        <div class="auth-form-side">
            <h3><?php echo $lang['welcome_back']; ?></h3>
            <p class="auth-sub"><?php echo $lang['enter_creds']; ?></p>

            <!-- Show message if redirected from another page -->
            <?php if (isset($_GET['msg'])): ?>
                <div class="info-msg">
                    <?php echo htmlspecialchars($_GET['msg']); ?>
                </div>
            <?php endif; ?>

            <!-- Show error if login failed -->
            <?php if ($error): ?>
                <p class="error-msg"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <label for="email"><?php echo $lang['email']; ?></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="name@domain.com"
                    required
                >

                <div class="password-row">
                    <label for="password"><?php echo $lang['password']; ?></label>
                    <a href="#" class="forgot-link">
                        <?php echo $lang['forgot_password']; ?>
                    </a>
                </div>

                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    >
                    <!-- Eye icon to show/hide password -->
                    <i class="fa fa-eye eye-icon" onclick="togglePassword()"></i>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" class="checkbox-label">
                        <?php echo $lang['keep_signed']; ?>
                    </label>
                </div>

                <button type="submit" class="btn-auth">
                    <?php echo $lang['sign_in']; ?> &#8594;
                </button>

            </form>

            <div class="divider">
                <span><?php echo $lang['or_continue']; ?></span>
            </div>

            <div class="social-buttons">
                <button class="btn-social">Google</button>
                <button class="btn-social">Apple</button>
            </div>

            <p class="auth-switch">
                <?php echo $lang['new_here']; ?>
                <a href="register.php"><?php echo $lang['register']; ?></a>
            </p>

        </div>
    </div>
</div>

<!-- FOOTER -->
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

<script src="script.js"></script>
</body>
</html>