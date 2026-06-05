<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include 'config.php';
include 'lang.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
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
        <i class="fa fa-search search-icon"></i>
        <?php include 'language_switcher.php'; ?>
        <a href="add_service.php" class="btn-green">
            <?php echo $lang['start_selling']; ?>
        </a>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-text">
        <h1><?php echo $lang['hero_title']; ?> <br>
            <strong><?php echo $lang['hero_strong']; ?></strong>
        </h1>
        <p><?php echo $lang['hero_sub']; ?></p>

        <div class="search-bar">
            <input type="text" id="searchInput" 
                   placeholder="<?php echo $lang['search_placeholder']; ?>">
            <a href="services.php" class="btn-green">
                <?php echo $lang['find_talent']; ?>
            </a>
        </div>

        <div class="tags">
            <a href="services.php" class="tag"><?php echo $lang['tutoring']; ?></a>
            <a href="services.php" class="tag"><?php echo $lang['cleaning']; ?></a>
            <a href="services.php" class="tag"><?php echo $lang['gardening']; ?></a>
            <a href="services.php" class="tag"><?php echo $lang['sewing']; ?></a>
            <a href="services.php" class="tag"><?php echo $lang['coding']; ?></a>
        </div>
    </div>

    <div class="hero-image">
        <img src="img/community.jpg" alt="Community"> 
    </div>
</section>

<!-- EXPLORE CATEGORIES -->
<section class="categories-section">
    <div class="section-header">
        <div>
            <h2><?php echo $lang['explore_categories']; ?></h2>
            <p class="muted"><?php echo $lang['browse_services']; ?></p>
        </div>
        <a href="services.php" class="view-all">View All Categories →</a>
    </div>

   
<div class="categories-grid">
    <a href="services.php" class="category-card cat-small">
        <img src="img/tutoring.jpg" alt="Tutoring">
        <span><?php echo $lang['tutoring']; ?></span>
    </a>
    <a href="services.php" class="category-card cat-wide">
        <img src="img/coding.jpg" alt="Coding">
        <span><?php echo $lang['coding']; ?></span>
    </a>
    <a href="services.php" class="category-card cat-small">
        <img src="img/cleaning.jpg" alt="Cleaning">
        <span><?php echo $lang['cleaning']; ?></span>
    </a>
    <a href="services.php" class="category-card cat-small">
        <img src="img/gardening.jpg" alt="Gardening">
        <span><?php echo $lang['gardening']; ?></span>
    </a>
    <a href="services.php" class="category-card cat-small">
        <img src="img/sewing.jpg" alt="Sewing">
        <span><?php echo $lang['sewing']; ?></span>
    </a>
</div>
</section>

<!-- FEATURED SERVICES -->
<section class="featured-section">
    <div class="section-header center">
        <h2>Featured Services</h2>
        <p class="muted">Explore some of the most popular services offered by users on the platform</p>
    </div>

    <div class="services-grid">
        <?php
        // Fetch 3 services with provider name
        $sql    = "SELECT s.*, u.name as provider_name 
                   FROM services s 
                   JOIN users u ON s.user_id = u.user_id 
                   LIMIT 3";
        $result = mysqli_query($conn, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $i = 0;
            while ($row = mysqli_fetch_assoc($result)) {

                // Match image to service type
                $title_lower = strtolower($row['title']);
                if (strpos($title_lower, 'math') !== false || strpos($title_lower, 'tutor') !== false) {
                $img = "img/math_tutor.jpg";
                } elseif (strpos($title_lower, 'web') !== false || strpos($title_lower, 'coding') !== false) {
                $img = "img/web_dev.jpg";
                } elseif (strpos($title_lower, 'garden') !== false) {
                $img = "img/gardening.jpg";
                } elseif (strpos($title_lower, 'clean') !== false) {
                $img = "img/cleaning.jpg";
                } elseif (strpos($title_lower, 'hair') !== false || strpos($title_lower, 'braid') !== false) {
                $img = "img/braiding.jpg";
                } elseif (strpos($title_lower, 'sew') !== false) {
                $img = "img/sewing.jpg";
                } elseif (strpos($title_lower, 'design') !== false) {
                $img = "img/graphic_design.jpg";
                } else {
                $img = "img/community.jpg"; 
                }


                // First card gets TOP RATED badge
                $badge = ($i === 0) ? "<span class='top-badge'>TOP RATED</span>" : "";

                echo "
                <div class='service-card'>
                    <div class='service-card-img'>
                        $badge
                        <img src='$img' alt='" . htmlspecialchars($row['title']) . "'>
                    </div>
                    <div class='service-card-body'>
                        <div class='card-title-row'>
                            <h4>" . htmlspecialchars($row['title']) . "</h4>
                            <span class='card-rating'>5.0</span>

                        </div>
                        <p class='card-provider'>by " . htmlspecialchars($row['provider_name']) . "</p>
                        <p class='card-desc'>" . htmlspecialchars($row['description']) . "</p>
                        <div class='service-card-footer'>
                            <span class='price'>R" . number_format($row['price'], 2) . " <small>/session</small></span>
                            <a href='booking.php?service_id=" . $row['service_id'] . "' class='btn-book'>Book Now</a>
                        </div>
                    </div>
                </div>";

                $i++;
            }
        } else {
            echo "<p class='muted'>No services yet. Add some in phpMyAdmin.</p>";
        }
        ?>
    </div>
</section>

<!-- CTA BANNER -->
<section class="cta-section">
    <div class="cta-banner">
        <h2><?php echo $lang['cta_title']; ?></h2>
        <p><?php echo $lang['cta_sub']; ?></p>
        <div class="cta-buttons">
            <a href="register.php" class="btn-white">
                <?php echo $lang['get_started']; ?>
            </a>
            <a href="services.php" class="btn-outline-white">
                <?php echo $lang['browse_services']; ?>
            </a>
        </div>
    </div>
</section>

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