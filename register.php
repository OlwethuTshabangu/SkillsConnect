<?php
session_start();
include 'config.php';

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
        <h1>Begin your <span class="green-text">creative</span><br>journey.</h1>
    </div>

    <!-- RIGHT FORM CARD -->
    <div class="register-card">
        <h3>Create Account</h3>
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

                <label for="name">Full Name</label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    placeholder="e.g. Julian Barnes" 
                    required
                >

                <label for="email">Email Address</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    placeholder="julian@gmail.com" 
                    required
                >

                <div class="two-col">
                    <div>
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input 
                                type="password" 
                                id="password" 
                                name="password" 
                                placeholder="••••••••" 
                                required
                            >
                            <span class="eye-icon" onclick="togglePassword()">👁</span>
                        </div>
                    </div>
                    <div>
                        <label for="confirm_password">Confirm Password</label>
                        <input 
                            type="password" 
                            id="confirm_password" 
                            name="confirm_password" 
                            placeholder="••••••••" 
                            required
                        >
                    </div>
                </div>

                <div class="checkbox-row">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms" class="checkbox-label">
                        I agree to the Terms of Service and Community Guidelines.
                    </label>
                </div>

                <button type="submit" class="btn-auth">
                    Create My Account →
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
<footer class="auth-footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>