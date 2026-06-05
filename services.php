<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';
include 'lang.php';

// Fetch all services with provider name from database
$sql = "SELECT s.*, u.name AS provider_name
        FROM services s
        JOIN users u ON s.user_id = u.user_id
        ORDER BY s.service_id";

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>

    <div class="nav-links">
        <a href="index.php"><?php echo $lang['home']; ?></a>
        <a href="services.php" class="active"><?php echo $lang['services']; ?></a>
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
        <div class="search-bar-nav">
            <input type="text" id="searchInput" 
                   placeholder="<?php echo $lang['search_placeholder']; ?>">
            <i class="fa fa-search search-icon"></i>
        </div>
        <?php include 'language_switcher.php'; ?>
        <a href="add_service.php" class="btn-green">
            <?php echo $lang['start_selling']; ?>
        </a>
    </div>
</nav>

<!-- PAGE LAYOUT: SIDEBAR + MAIN -->
<div class="services-layout">

    <!-- LEFT SIDEBAR -->
    <aside class="sidebar">

        <h4><?php echo $lang['categories']; ?></h4>
        <div class="filter-group">
            <label class="radio-label">
                <input type="radio" name="category" value="all" checked 
                       onchange="filterServices()"> All
            </label>
            <label class="radio-label">
                <input type="radio" name="category" value="tutoring" 
                       onchange="filterServices()"> <?php echo $lang['tutoring']; ?>
            </label>
            <label class="radio-label">
                <input type="radio" name="category" value="cleaning" 
                       onchange="filterServices()"> <?php echo $lang['cleaning']; ?>
            </label>
            <label class="radio-label">
                <input type="radio" name="category" value="gardening" 
                       onchange="filterServices()"> <?php echo $lang['gardening']; ?>
            </label>
            <label class="radio-label">
                <input type="radio" name="category" value="sewing" 
                       onchange="filterServices()"> <?php echo $lang['sewing']; ?>
            </label>
            <label class="radio-label">
                <input type="radio" name="category" value="coding" 
                       onchange="filterServices()"> <?php echo $lang['coding']; ?>
            </label>
        </div>

        <h4 style="margin-top:24px;"><?php echo $lang['price_range']; ?></h4>
        <div class="filter-group">
            <input
                type="range"
                id="priceRange"
                min="50"
                max="500"
                value="500"
                oninput="updatePrice(this.value)"
                class="price-slider"
            >
            <div class="price-labels">
                <span>R50</span>
                <span id="priceValue">R500+</span>
            </div>
        </div>

        <h4 style="margin-top:24px;"><?php echo $lang['experience']; ?></h4>
        <div class="filter-group">
            <span class="exp-badge beginner"><?php echo $lang['beginner']; ?></span>
            <span class="exp-badge intermediate"><?php echo $lang['intermediate']; ?></span>
            <span class="exp-badge expert"><?php echo $lang['expert']; ?></span>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="services-main">

        <!-- PAGE HEADER -->
        <div class="services-top-bar">
            <div>
                <h2><?php echo $lang['services_title']; ?></h2>
                <p class="muted"><?php echo $lang['services_sub']; ?></p>
            </div>
            <div class="sort-bar">
                <span class="muted"><?php echo $lang['sort_by']; ?>:</span>
                <select id="sortSelect" onchange="sortServices()">
                    <option value="default"><?php echo $lang['most_popular']; ?></option>
                    <option value="price-low"><?php echo $lang['price_low']; ?></option>
                    <option value="price-high"><?php echo $lang['price_high']; ?></option>
                </select>
            </div>
        </div>

        <!-- SERVICE CARDS GRID -->
        <div class="services-grid" id="servicesGrid">

            <?php
            if (mysqli_num_rows($result) > 0) {

                while ($row = mysqli_fetch_assoc($result)) {

                    // Get provider initials e.g. Nomsa Dube = ND
                    $provider_name = $row['provider_name'];
                    $name_parts    = explode(" ", $provider_name);
                    $initials      = "";
                    foreach ($name_parts as $part) {
                        $initials .= strtoupper(substr($part, 0, 1));
                    }

                    // Match image and rating to service title
                    $title_lower = strtolower($row['title']);

                    if (strpos($title_lower, 'math') !== false) {
                        $img     = "img/math_tutor.jpg";
                        $rating  = "5.0";
                        $reviews = "24 reviews";

                    } elseif (strpos($title_lower, 'garden') !== false) {
                        $img     = "img/gardening.jpg";
                        $rating  = "4.6";
                        $reviews = "32 reviews";

                    } elseif (strpos($title_lower, 'web') !== false) {
                        $img     = "img/web_dev.jpg";
                        $rating  = "4.9";
                        $reviews = "25 reviews";

                    } elseif (strpos($title_lower, 'house') !== false || strpos($title_lower, 'clean') !== false) {
                        $img     = "img/cleaning.jpg";
                        $rating  = "4.9";
                        $reviews = "46 reviews";

                    } elseif (strpos($title_lower, 'hair') !== false) {
                        $img     = "img/braiding.jpg";
                        $rating  = "4.7";
                        $reviews = "34 reviews";

                    } elseif (strpos($title_lower, 'graphic') !== false) {
                        $img     = "img/graphic_design.jpg";
                        $rating  = "5.0";
                        $reviews = "31 reviews";
                        
                    }elseif (strpos($title_lower, 'sew') !== false) {
                        $img     = "img/sewing.jpg";
                        $rating  = "4.8";
                        $reviews = "18 reviews";

                    } else {
                        $img     = "img/community.jpg";
                        $rating  = "4.5";
                        $reviews = "10 reviews";
                    }

                    // Output service card
                    echo "
                    <div class='service-card'
                         data-price='" . $row['price'] . "'
                         data-title='" . strtolower($row['title']) . "'>

                        <!-- SERVICE IMAGE -->
                        <div class='service-card-img'>
                            <img src='$img' alt='" . htmlspecialchars($row['title']) . "'>
                        </div>

                        <!-- CARD BODY -->
                        <div class='service-card-body'>

                            <!-- PROVIDER ROW -->
                            <div class='provider-row'>
                                <div class='provider-avatar'>$initials</div>
                                <div class='provider-info'>
                                    <a href='profile.php?user_id=" . $row['user_id'] . "'
                                       class='provider-name'>
                                        " . htmlspecialchars($provider_name) . "
                                    </a>
                                    <span class='provider-rating'>
                                        &#9733; $rating ($reviews)
                                    </span>
                                </div>
                            </div>

                            <!-- SERVICE TITLE -->
                            <h4 class='service-title'>
                                " . htmlspecialchars($row['title']) . "
                            </h4>

                            <!-- DESCRIPTION -->
                            <p class='card-desc'>
                                " . htmlspecialchars($row['description']) . "
                            </p>

                            <!-- PRICE AND BUTTON -->
                            <div class='service-card-footer'>
                                <div class='price-wrap'>
                                    <span class='starting'>STARTING AT</span>
                                    <span class='price'>
                                        R" . number_format($row['price'], 2) . "
                                        <small>/hour</small>
                                    </span>
                                </div>
                                <a href='booking.php?service_id=" . $row['service_id'] . "'
                                   class='btn-view'>
                                    View Details
                                </a>
                            </div>

                        </div>
                    </div>";
                }

            } else {
                echo "<p class='muted'>No services found.</p>";
            }
            ?>

        </div>

    </main>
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