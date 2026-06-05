<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';

// Must be logged in to list a service
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=Please log in to list a service");
    exit();
}

$user_id = $_SESSION['user_id'];
$success = false;
$error   = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price       = mysqli_real_escape_string($conn, $_POST['price']);
    $category    = mysqli_real_escape_string($conn, $_POST['category']);

    // Basic validation
    if (empty($title) || empty($description) || empty($price)) {
        $error = "Please fill in all fields.";
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = "Please enter a valid price.";
    } else {
        // Insert new service linked to logged in user
        $sql = "INSERT INTO services (title, description, price, user_id) 
                VALUES ('$title', '$description', '$price', $user_id)";

        if (mysqli_query($conn, $sql)) {
            $success = true;
        } else {
            $error = "Failed to add service: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List a Service - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="profile.php">Profile</a>
    </div>
    <div class="nav-right">
        <i class="fa fa-search search-icon"></i>
        <a href="add_service.php" class="btn-green">Start Selling</a>
    </div>
</nav>

<div class="booking-wrapper">

    <?php if ($success): ?>
        <!-- SUCCESS MESSAGE -->
        <div class="success-box">
            <h3>Service Listed!</h3>
            <p>Your service has been added successfully and is now visible to buyers.</p>
            <div style="display:flex; gap:12px; justify-content:center; margin-top:16px;">
                <a href="add_service.php" class="btn-green">Add Another Service</a>
                <a href="services.php" class="btn-analytics">View Services</a>
            </div>
        </div>

    <?php else: ?>

        <h2>List Your Service</h2>
        <p class="muted" style="margin-bottom:24px;">
            Fill in the details below to offer your service on SkillsConnect.
        </p>

        <?php if ($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <div class="booking-form-card">

            <form method="POST" action="add_service.php">

                <!-- SERVICE TITLE -->
                <label for="title">Service Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    placeholder="e.g. Math Tutoring for Grade 10-12"
                    required
                >

                <!-- CATEGORY -->
                <label for="category">Category</label>
                <select
                    id="category"
                    name="category"
                    style="width:100%; padding:10px 14px; border:1px solid #d4c99a;
                           border-radius:6px; font-size:0.95rem; background:#FFF8EF;
                           outline:none; color:#333;"
                >
                    <option value="tutoring">Tutoring</option>
                    <option value="cleaning">Cleaning</option>
                    <option value="gardening">Gardening</option>
                    <option value="coding">Coding</option>
                    <option value="hair">Hair &amp; Beauty</option>
                    <option value="design">Graphic Design</option>
                    <option value="sewing">Sewing</option>
                    <option value="other">Other</option>
                </select>

                <!-- DESCRIPTION -->
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    class="project-notes"
                    placeholder="Describe what you offer, your experience, and what clients can expect..."
                    required
                ></textarea>

                <!-- PRICE -->
                <label for="price">Price (R)</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    placeholder="e.g. 150"
                    min="1"
                    step="0.01"
                    required
                >

                <!-- SUBMIT -->
                <button type="submit" class="btn-submit">
                    List My Service →
                </button>

            </form>

        </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back-link">← Back to Dashboard</a>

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