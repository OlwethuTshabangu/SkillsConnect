<?php
session_start();
include 'config.php';

// Determine which profile to show
if (isset($_GET['user_id'])) {
    $profile_user_id = intval($_GET['user_id']);
} elseif (isset($_SESSION['user_id'])) {
    $profile_user_id = $_SESSION['user_id'];
} else {
    header("Location: login.php");
    exit();
}

// Fetch user info
$user_sql    = "SELECT * FROM users WHERE user_id = $profile_user_id";
$user_result = mysqli_query($conn, $user_sql);
$user        = mysqli_fetch_assoc($user_result);

if (!$user) {
    die("Profile not found.");
}

// Fetch this user's services
$services_sql    = "SELECT * FROM services WHERE user_id = $profile_user_id";
$services_result = mysqli_query($conn, $services_sql);
$services        = [];
while ($s = mysqli_fetch_assoc($services_result)) {
    $services[] = $s;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['name']); ?> - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
        <i class="fa fa-search search-icon"></i>
        <a href="add_service.php" class="btn-green">Start Selling</a>
    </div>
</nav>

<!-- PROFILE HERO CARD -->
<div class="profile-page-wrapper">
    <div class="profile-hero-card">

        <!-- LEFT — photo and availability -->
<div class="profile-photo-wrap">
    <div class="profile-photo-bg">
        <div class="profile-photo-placeholder">
            <?php
            // Get initials from user's name
            $name_parts = explode(' ', $user['name']);
            $initials   = strtoupper(substr($name_parts[0], 0, 1));
            if (isset($name_parts[1])) {
                $initials .= strtoupper(substr($name_parts[1], 0, 1));
            }
            echo $initials;
            ?>
        </div>
    </div>
    <div class="availability-badge">
        <span class="avail-label">AVAILABILITY</span>
        <span class="avail-status">Accepting New Clients</span>
    </div>
</div>

        <!-- RIGHT — profile info -->
        <div class="profile-details">
            <span class="profile-tag">SERVICE PROVIDER PROFILE</span>
            <span class="profile-rating-inline">★ 4.9 (12 reviews)</span>

            <h1 class="profile-name">
                <?php echo htmlspecialchars($user['name']); ?>
            </h1>

            <p class="profile-bio">
                <?php echo htmlspecialchars($user['name']); ?> is an experienced 
                service provider dedicated to delivering quality work and helping 
                clients achieve their goals through clear and professional service.
            </p>

            <!-- STATS ROW -->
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

    </div>

    <!-- SKILLS & SERVICES CARD -->
    <div class="profile-section-card">
        <h3 class="profile-section-title">Skills / Services</h3>

        <?php if (count($services) > 0): ?>
            <div class="profile-services-grid">

              
                <div class="profile-skill-card">
                <i class="fa fa-star skill-star"></i>   
                <ul class="skill-list">       
                <?php foreach ($services as $s): ?>           
                    <li>• <?php echo htmlspecialchars($s['title']); ?></li>      
                    <?php endforeach; ?>
                </ul>
            </div>

                <!-- CREAM BLOCK — shows first service rate and book button -->
                <div class="profile-rate-card">
                    <p class="rate-label">Service Rate</p>
                    <h3 class="rate-price">
                        R<?php echo number_format($services[0]['price'], 2); ?>
                        <span>/hr</span>
                    </h3>
                    <a href="booking.php?service_id=<?php echo $services[0]['service_id']; ?>"
                       class="btn-book-session">
                        Book a Session
                    </a>
                </div>

            </div>
        <?php else: ?>
            <p class="muted">No services listed yet.</p>
        <?php endif; ?>
    </div>

    <!-- CLIENT REVIEWS CARD -->
    <div class="profile-section-card">
        <div class="reviews-header">
            <div>
                <h3 class="profile-section-title">Client Reviews</h3>
                <p class="muted">Hear from clients who have used this service</p>
            </div>
            <div class="review-arrows">
                <button class="arrow-btn"><i class="fa fa-chevron-left"></i></button>
                <button class="arrow-btn"><i class="fa fa-chevron-right"></i></button>
            </div>
        </div>

        <div class="reviews-grid">
            <div class="review-card">
                <div class="reviewer-row">
                    <div class="reviewer-avatar">ET</div>
                    <strong>Elena Thorne</strong>
                    <span class="stars">
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                    <i class="fa fa-star"></i>
                </span>
                </div>
                <p class="review-text">"Very helpful and patient tutor."</p>
            </div>

            <div class="review-card">
                <div class="reviewer-row">
                    <div class="reviewer-avatar">MC</div>
                    <strong>Marcus Chen</strong>
                    <span class="stars">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                    </span>
                </div>
                <p class="review-text">"Great service, improved my marks a lot."</p>
            </div>
        </div>

        <div class="view-all-reviews">
            <a href="#">View All 12 Reviews →</a>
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