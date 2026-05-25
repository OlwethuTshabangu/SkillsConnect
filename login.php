<?php
session_start();
include 'config.php';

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

        // Send admin to admin panel, users to home
        if ($user['role'] == 'admin') {
            header("Location: admin/dashboard.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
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
</head>
<body class="auth-body">

<div class="auth-wrapper">
    <div class="auth-card">

        <!-- LEFT GREEN PANEL -->
        <div class="auth-panel">
            <h2>SkillsConnect</h2>
            <p>Join our community of craftsmen, thinkers, and creators sharing skills.</p>
            <div class="panel-line"></div>
        </div>

        <!-- RIGHT FORM PANEL -->
        <div class="auth-form-side">
            <h3>Welcome Back</h3>
            <p class="auth-sub">Enter your credentials.</p>

            <?php if ($error): ?>
                <p class="error-msg"><?php echo $error; ?></p>
            <?php endif; ?>

            <form method="POST" action="login.php">

                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="name@domain.com" 
                    required
                >

                <div class="password-row">
                    <label for="password">Password</label>
                    <a href="#" class="forgot-link">Forgot Password?</a>
                </div>
                <div class="password-wrap">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="••••••••" 
                        required
                    >
                    <!-- Toggle password visibility -->
                    <span class="eye-icon" onclick="togglePassword()">👁</span>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember" class="checkbox-label">Keep me signed in</label>
                </div>

                <button type="submit" class="btn-auth">
                    Sign In to SkillsConnect →
                </button>

            </form>

            <div class="divider"><span>OR CONTINUE WITH</span></div>

            <div class="social-buttons">
                <button class="btn-social">Google</button>
                <button class="btn-social">Apple</button>
            </div>

            <p class="auth-switch">
                New here? <a href="register.php">Register</a>
            </p>
        </div>

    </div>
</div>

<!-- FOOTER -->
<footer class="auth-footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>