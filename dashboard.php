<?php
session_start();
include 'config.php';
include 'lang.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Send admin to admin panel
if ($_SESSION['role'] == 'admin') {
    header("Location: admin/admin_dashboard.php");
    exit();
}

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Fetch this user's bookings
$bookings_sql    = "SELECT b.*, s.title, s.price
                    FROM bookings b
                    JOIN services s ON b.service_id = s.service_id
                    WHERE b.user_id = $user_id
                    ORDER BY b.date DESC";
$bookings_result = mysqli_query($conn, $bookings_sql);

// Count total bookings
$count_sql      = "SELECT COUNT(*) as total FROM bookings WHERE user_id = $user_id";
$count_result   = mysqli_query($conn, $count_sql);
$count_row      = mysqli_fetch_assoc($count_result);
$total_bookings = $count_row['total'];

// Calculate total spent
$spent_sql    = "SELECT SUM(s.price) as total_spent
                 FROM bookings b
                 JOIN services s ON b.service_id = s.service_id
                 WHERE b.user_id = $user_id";
$spent_result = mysqli_query($conn, $spent_sql);
$spent_row    = mysqli_fetch_assoc($spent_result);
$total_spent  = $spent_row['total_spent'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="dashboard-body">

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php"><?php echo $lang['home']; ?></a>
        <a href="services.php"><?php echo $lang['services']; ?></a>
        <a href="dashboard.php" class="active"><?php echo $lang['dashboard']; ?></a>
        <a href="profile.php"><?php echo $lang['profile']; ?></a>
    </div>
    <div class="nav-right">
        <div class="search-bar-nav">
            <input type="text" placeholder="Search skills...">
            <i class="fa fa-search search-icon"></i>
        </div>
        <?php include 'language_switcher.php'; ?>
        <a href="add_service.php" class="btn-green">
            <?php echo $lang['start_selling']; ?>
        </a>
    </div>
</nav>

<!-- DASHBOARD LAYOUT -->
<div class="dashboard-layout">

    <!-- LEFT SIDEBAR -->
    <aside class="dashboard-sidebar">

        <!-- USER AVATAR AND NAME -->
        <div class="dash-user">
            <div class="dash-avatar">
                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
            </div>
            <span class="dash-username">
                <?php echo htmlspecialchars($user_name); ?>
            </span>
        </div>

        <!-- Sidebar navigation links -->
        <nav class="dash-nav">
            <a href="dashboard.php" class="dash-link active">
                <i class="fa fa-chart-pie dash-icon"></i>
                <?php echo $lang['overview']; ?>
            </a>
            <a href="my_bookings.php" class="dash-link">
                <i class="fa fa-calendar dash-icon"></i>
                <?php echo $lang['my_bookings']; ?>
            </a>
            <a href="my_services.php" class="dash-link">
                <i class="fa fa-tools dash-icon"></i>
                <?php echo $lang['my_services']; ?>
            </a>
            <a href="add_service.php" class="dash-link">
                <i class="fa fa-plus dash-icon"></i>
                <?php echo $lang['add_service']; ?>
            </a>
        </nav>

        <div class="dash-divider"></div>

        <nav class="dash-nav">
            <a href="#" class="dash-link">
                <i class="fa fa-cog dash-icon"></i>
                <?php echo $lang['settings']; ?>
            </a>
            <a href="logout.php" class="dash-link signout">
                <i class="fa fa-sign-out-alt dash-icon"></i>
                <?php echo $lang['sign_out']; ?>
            </a>
        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-main">

        <!-- PAYMENT SUCCESS MESSAGE -->
        <?php if (isset($_GET['payment']) && $_GET['payment'] == 'success'): ?>
            <div class="info-msg" style="margin-bottom:20px;">
                <i class="fa fa-check-circle"></i>
                Payment successful! Your booking has been confirmed.
            </div>
        <?php endif; ?>

        <!-- GREETING -->
        <div class="dash-greeting">
            <div>
                <?php
                $hour = (int)date('H');
                if ($hour >= 5 && $hour < 12) {
                    $greeting = $lang['good_morning'];
                } elseif ($hour >= 12 && $hour < 17) {
                    $greeting = $lang['good_afternoon'];
                } elseif ($hour >= 17 && $hour < 21) {
                    $greeting = $lang['good_evening'];
                }else {
                    $greeting = $lang['good_night'];
                }
                ?>
                <h2>
                <?php echo $greeting; ?>, 
                <?php echo htmlspecialchars($user_name) . "!"; ?>
            </h2>
                <p class="muted">
                    You have <?php echo $total_bookings; ?>
                    <?php echo $lang['bookings_today']; ?>
                </p>
            </div>
            
            <div class="dash-actions">
                <a href="#" class="btn-analytics">
                    <?php echo $lang['view_analytics']; ?>
                </a>
                <a href="add_service.php" class="btn-green">
                    <i class="fa fa-plus"></i> Service
                </a>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="stats-grid">

            <div class="stat-card green-tint">
                <div class="stat-icon">
                    <i class="fa fa-coins"></i>
                </div>
                <p class="stat-label"><?php echo $lang['monthly_earnings']; ?></p>
                <h3 class="stat-value">
                    R<?php echo number_format($total_spent, 2); ?>
                </h3>
            </div>

            <div class="stat-card pink-tint">
                <div class="stat-icon">
                    <i class="fa fa-calendar-check"></i>
                </div>
                <p class="stat-label"><?php echo $lang['total_bookings']; ?></p>
                <h3 class="stat-value"><?php echo $total_bookings; ?></h3>
            </div>

            <div class="stat-card olive-tint">
                <div class="stat-icon">
                    <i class="fa fa-star"></i>
                </div>
                <p class="stat-label"><?php echo $lang['avg_rating']; ?></p>
                <h3 class="stat-value">4.92</h3>
            </div>

        </div>

        <!-- BOTTOM SECTION -->
        <div class="dash-bottom">

            <!-- UPCOMING BOOKINGS -->
            <div class="dash-bookings">
                <h4>
                    <?php echo $lang['upcoming_bookings']; ?>
                    <span class="dot-green">
                        <i class="fa fa-circle" style="font-size:0.5rem;"></i>
                    </span>
                </h4>

                <?php
                mysqli_data_seek($bookings_result, 0);

                if (mysqli_num_rows($bookings_result) > 0) {
                    while ($booking = mysqli_fetch_assoc($bookings_result)) {

                        $status      = $booking['status'] ?? 'pending';
                        $badge_class = ($status == 'confirmed') ? 'badge-confirmed' : 'badge-pending';

                        echo "<div class='booking-row'>";
                        echo "<div class='booking-thumb'>";
                        echo "<i class='fa fa-clipboard'></i>";
                        echo "</div>";
                        echo "<div class='booking-info'>";
                        echo "<strong>" . htmlspecialchars($booking['title']) . "</strong>";
                        echo "<span class='booking-date'>";
                        echo "&#8226; " . $booking['date'] . " " . $booking['time'];
                        echo "</span>";
                        echo "</div>";
                        echo "<span class='price-tag'>R" . number_format($booking['price'], 2) . "</span>";
                        echo "<span class='status-badge $badge_class'>" . strtoupper($status) . "</span>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='muted' style='padding:20px 0;'>";
                    echo $lang['no_bookings'] . " ";
                    echo "<a href='services.php' class='view-all'>";
                    echo $lang['browse_services_link'] . " &#8594;";
                    echo "</a></p>";
                }
                ?>
            </div>

            <!-- RECENT MESSAGES -->
            <div class="dash-messages">
                <div class="messages-header">
                    <h4><?php echo $lang['recent_messages']; ?></h4>
                    <a href="#" class="view-all"><?php echo $lang['see_all']; ?></a>
                </div>

                <div class="message-row">
                    <div class="msg-avatar">SJ</div>
                    <div class="msg-info">
                        <strong>Sarah Jenkins</strong>
                        <p>Hi! Can I bring my study materials?</p>
                    </div>
                </div>

                <div class="message-row">
                    <div class="msg-avatar">ML</div>
                    <div class="msg-info">
                        <strong>Marcus Lee</strong>
                        <p>The glazing work looks great!</p>
                    </div>
                </div>
            </div>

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