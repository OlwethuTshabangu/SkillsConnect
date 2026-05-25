<?php
session_start();
include 'config.php';

// If viewing own profile use session, otherwise use URL parameter
if (isset($_GET['user_id'])) {
    $profile_user_id = intval($_GET['user_id']);
} elseif (isset($_SESSION['user_id'])) {
    $profile_user_id = $_SESSION['user_id'];
} else {
    // Not logged in, redirect to login
    header("Location: login.php");
    exit();
}

// Fetch the user info
$user_sql    = "SELECT * FROM users WHERE user_id = $profile_user_id";
$user_result = mysqli_query($conn, $user_sql);
$user        = mysqli_fetch_assoc($user_result);

if (!$user) {
    die("Profile not found.");
}

// Fetch ONLY this user's services
$services_sql    = "SELECT * FROM services WHERE user_id = $profile_user_id LIMIT 1";
$services_result = mysqli_query($conn, $services_sql);
$service         = mysqli_fetch_assoc($services_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['name']); ?> - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="profile.php" class="active">Profile</a>
        <a href="register.php">Register</a>
    </div>
    <div class="nav-right">
        <span class="search-icon">🔍</span>
        <a href="services.php" class="btn-green">Start Selling</a>
    </div>
</nav>

<!-- PROFILE HERO -->
<section class="profile-hero">

    <!-- LEFT — photo and availability -->
    <div class="profile-photo-wrap">
        <div class="profile-photo-placeholder">
            <?php echo strtoupper(substr($user['name'], 0, 2)); ?>
        </div>
        <div class="availability-badge">
            <span class="avail-label">AVAILABILITY</span>
            <span class="avail-status">Accepting New Clients</span>
        </div>
    </div>

    <!-- RIGHT — name and details -->
    <div class="profile-details">
        <span class="profile-tag">SERVICE PROVIDER PROFILE</span>
        <div class="profile-rating">★ 4.9 (12 reviews)</div>
        <h1 class="profile-name"><?php echo htmlspecialchars($user['name']); ?></h1>
        <p class="profile-bio">
            An experienced service provider dedicated to delivering quality work 
            and helping clients achieve their goals through reliable and 
            professional services.
        </p>

        <!-- STATS -->
        <div class="profile-stats">
            <div class="profile-stat">
                <span class="stat-label-sm">Response Time</span>
                <span class="stat-val-sm">~1 Hour</span>
            </div>
            <div class="profile-stat">
                <span class="stat-label-sm">Location</span>
                <span class="stat-val-sm">Pretoria, South Africa</span>
            </div>
            <div class="profile-stat">
                <span class="stat-label-sm">Member Since</span>
                <span class="stat-val-sm">May 2025</span>
            </div>
        </div>
    </div>

</section>

<!-- SKILLS & SERVICES — only 2 blocks -->
<section class="profile-section">
    <h3 class="profile-section-title">Skills / Services</h3>

    <?php if ($service): ?>
        <div class="profile-services-grid">

            <!-- GREEN BLOCK — skill name -->
            <div class="profile-skill-card">
                <span class="skill-star">✦</span>
                <p><?php echo htmlspecialchars($service['title']); ?></p>
            </div>

            <!-- CREAM BLOCK — rate and book button -->
            <div class="profile-rate-card">
                <p class="rate-label">Service Rate</p>
                <h3 class="rate-price">
                    R<?php echo number_format($service['price'], 2); ?> 
                    <span>/session</span>
                </h3>
                <a href="booking.php?service_id=<?php echo $service['service_id']; ?>" 
                   class="btn-book-session">
                    Book a Session
                </a>
            </div>

        </div>
    <?php else: ?>
        <p class="muted">No services listed yet.</p>
    <?php endif; ?>

</section>

<!-- CLIENT REVIEWS — only 2 review cards -->
<section class="profile-section">
    <div class="reviews-header">
        <div>
            <h3 class="profile-section-title">Client Reviews</h3>
            <p class="muted">Hear from clients who have used this service</p>
        </div>
        <div class="review-arrows">
            <button class="arrow-btn">←</button>
            <button class="arrow-btn">→</button>
        </div>
    </div>

    <div class="reviews-grid">
        <div class="review-card">
            <div class="reviewer-row">
                <div class="reviewer-avatar">ET</div>
                <strong>Elena Thorne</strong>
                <span class="stars">★★★★★</span>
            </div>
            <p class="review-text">"Very helpful and patient. Highly recommend."</p>
        </div>

        <div class="review-card">
            <div class="reviewer-row">
                <div class="reviewer-avatar">MC</div>
                <strong>Marcus Chen</strong>
                <span class="stars">★★★★★</span>
            </div>
            <p class="review-text">"Great service, very professional."</p>
        </div>
    </div>

    <div class="view-all-reviews">
        <a href="#">View All 12 Reviews →</a>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>