<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillsConnect</title>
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
    </div>
    <div class="nav-right">
        <span class="search-icon">🔍</span>
        <a href="register.php" class="btn-green">Start Selling</a>
    </div>
</nav>

<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-text">
        <h1>Exchange <br><strong>Skills Easily</strong></h1>
        <p>Find, book, and offer services within your community.</p>

        <!-- SEARCH BAR -->
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="What are you looking for?">
            <a href="services.php" class="btn-green">Find Talent</a>
        </div>

        <!-- CATEGORY TAGS -->
        <div class="tags">
            <a href="services.php" class="tag">Tutoring</a>
            <a href="services.php" class="tag">Cleaning</a>
            <a href="services.php" class="tag">Gardening</a>
            <a href="services.php" class="tag">Sewing</a>
            <a href="services.php" class="tag">Coding</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=500" alt="Skills Exchange">
    </div>
</section>

<!-- EXPLORE CATEGORIES -->
<section class="categories-section">
    <div class="section-header">
        <div>
            <h2>Explore Categories</h2>
            <p class="muted">Browse services by categories</p>
        </div>
        <a href="services.php" class="view-all">View All Categories →</a>
    </div>

    <div class="categories-grid">
        <div class="category-card cat-small">
            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=400" alt="Tutoring">
            <span>Tutoring</span>
        </div>
        <div class="category-card cat-wide">
            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600" alt="Coding">
            <span>Coding</span>
        </div>
        <div class="category-card cat-small">
            <img src="https://images.unsplash.com/photo-1581578731548-c64695cc6952?w=400" alt="Cleaning">
            <span>Cleaning</span>
        </div>
        <div class="category-card cat-small">
            <img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400" alt="Gardening">
            <span>Gardening</span>
        </div>
        <div class="category-card cat-small">
            <img src="https://images.unsplash.com/photo-1582552938357-32b906df40cb?w=400" alt="Sewing">
            <span>Sewing</span>
        </div>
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
                    $img = "https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400";
                } elseif (strpos($title_lower, 'web') !== false || strpos($title_lower, 'coding') !== false) {
                    $img = "https://images.unsplash.com/photo-1547658719-da2b51169166?w=400";
                } elseif (strpos($title_lower, 'garden') !== false || strpos($title_lower, 'clean') !== false) {
                    $img = "https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400";
                } elseif (strpos($title_lower, 'hair') !== false || strpos($title_lower, 'braid') !== false) {
                    $img = "https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?w=400";
                } elseif (strpos($title_lower, 'sew') !== false) {
                    $img = "https://images.unsplash.com/photo-1582552938357-32b906df40cb?w=400";
                } else {
                    $img = "https://images.unsplash.com/photo-1611532736597-de2d4265fba3?w=400";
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
                            <span class='card-rating'>★ 5.0</span>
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
        <h2>Ready to start Exchanging skills?</h2>
        <p>Join the platform to offer your services or find trusted providers in your community.</p>
        <div class="cta-buttons">
            <a href="register.php" class="btn-white">Get Started</a>
            <a href="services.php" class="btn-outline-white">Browse Services</a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>