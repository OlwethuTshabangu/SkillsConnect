<?php
session_start();
include 'config.php';
include 'lang.php';

$error   = "";
$success = "";

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm  = $_POST['confirm_password'];

    // Check passwords match
    if ($password !== $confirm) {
        $error = "Passwords do not match.";

    } else {
        // Check if email already exists
        $check  = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check);

        if (mysqli_num_rows($result) > 0) {
            $error = "An account with this email already exists.";
        } else {
            // Insert new user — role defaults to 'user'
            $sql = "INSERT INTO users (name, email, password, role) 
                    VALUES ('$name', '$email', '$password', 'user')";

            if (mysqli_query($conn, $sql)) {
                $success = "Account created! You can now log in.";
            } else {
                $error = "Registration failed: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-body">

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <span class="muted">Already have an account?</span>
        <a href="login.php">Login</a>
    </div>
</nav>

<div class="register-wrapper">

    <!-- LEFT TEXT -->
    <div class="register-left">
        <h1><?php echo $lang['begin_journey']; ?> <span class="green-text"><?php echo $lang['creative']; ?></span><br><?php echo $lang['journey']; ?></h1>
    </div>

    <!-- RIGHT FORM CARD -->
    <div class="register-card">
        <h3><?php echo $lang['create_account']; ?></h3>
        <div class="form-underline"></div>

        <?php if ($success): ?>
            <div class="success-box">
                <p><?php echo $success; ?></p>
                <a href="login.php" class="btn-auth" style="display:inline-block; margin-top:10px;">
                    Go to Login
                </a>
            </div>
        <?php else: ?>

            <?php if ($error): ?>
                <p class="error-msg"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST" action="register.php">

                <label for="name"><?php echo $lang['full_name']; ?></label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="e.g. Julian Barnes" 
                    required
                >

                <label for="email"><?php echo $lang['email']; ?></label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="julian@gmail.com" 
                    required
                >

                <div class="two-col">
                    <div>
                        <label for="password"><?php echo $lang['password']; ?></label>
                        <div class="password-wrap">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="Enter your password" 
                                required
                            >
                            <i class="fa fa-eye eye-icon" onclick="togglePassword()"></i>
                        </div>
                    </div>
                    <div>
                        <label for="confirm_password"><?php echo $lang['confirm_password']; ?></label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="Enter your password"
                            required
                        >
                    </div>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms" class="checkbox-label">
                        <?php echo $lang['agree_terms']; ?>
                    </label>
                </div>

                <button type="submit" class="btn-auth">
                    <?php echo $lang['create_btn']; ?> &#8594;
                </button>

            </form>

            <div class="divider"><span>OR CONTINUE WITH</span></div>

            <div class="social-buttons">
                <button class="btn-social">Google</button>
                <button class="btn-social">Apple</button>
            </div>

        <?php endif; ?>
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