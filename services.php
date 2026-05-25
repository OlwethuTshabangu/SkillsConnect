<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config.php';

// Fetch all services from the database
$sql    = "SELECT * FROM services";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
        <a href="services.php" class="btn-green">Start Getting</a>
    </div>
</nav>

<!-- PAGE HEADER -->
<div class="page-header">
    <h2>Available Services</h2>
    <p class="muted">Find and book services offered by people in your community</p>
</div>

<!-- SERVICES LIST -->
<div class="services-container">
    <div class="services-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='service-card'>";
                echo "<div class='service-card-body'>";
                echo "<h4>" . htmlspecialchars($row['title']) . "</h4>";
                echo "<p>" . htmlspecialchars($row['description']) . "</p>";
                echo "<div class='service-card-footer'>";
                echo "<span class='price'>R" . number_format($row['price'], 2) . "</span>";
                echo "<a href='booking.php?service_id=" . $row['service_id'] . "' class='btn-green'>Book Now</a>";
                echo "</div>";
                echo "</div>";
                echo "</div>";
            }
        } else {
            echo "<p class='none'>No services found.</p>";
        }
        ?>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect. All rights reserved.</p>
</footer>

<script src="script.js"></script>
</body>
</html>