<?php
session_start();
include 'config.php';

// Redirect to login if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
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
$count_sql    = "SELECT COUNT(*) as total FROM bookings WHERE user_id = $user_id";
$count_result = mysqli_query($conn, $count_sql);
$count_row    = mysqli_fetch_assoc($count_result);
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
</head>
<body class="dashboard-body">

<!-- NAVBAR -->
<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="profile.php">Profile</a>
    </div>
    <div class="nav-right">
        <div class="search-bar-nav">
            <input type="text" placeholder="Search skills...">
            <span>🔍</span>
        </div>
        <a href="services.php" class="btn-green">Start Selling</a>
    </div>
</nav>

<!-- DASHBOARD LAYOUT -->
<div class="dashboard-layout">

    <!-- LEFT SIDEBAR -->
    <aside class="dashboard-sidebar">

        <!-- USER AVATAR -->
        <div class="dash-user">
            <div class="dash-avatar">
                <?php echo strtoupper(substr($user_name, 0, 1)); ?>
            </div>
            <span class="dash-username"><?php echo htmlspecialchars($user_name); ?></span>
        </div>

        <p class="sidebar-label">WORKSPACE</p>

        <nav class="dash-nav">
            <a href="dashboard.php" class="dash-link active">
                <span class="dash-icon">▦</span> Overview
            </a>
            <a href="dashboard.php" class="dash-link">
                <span class="dash-icon">📅</span> My Bookings
            </a>
            <a href="services.php" class="dash-link">
                <span class="dash-icon">🛠</span> My Services
            </a>
            <a href="services.php" class="dash-link">
                <span class="dash-icon">＋</span> Add Service
            </a>
        </nav>

        <div class="dash-divider"></div>

        <nav class="dash-nav">
            <a href="#" class="dash-link">
                <span class="dash-icon">⚙</span> Settings
            </a>
            <a href="logout.php" class="dash-link signout">
                <span class="dash-icon">→</span> Sign Out
            </a>
        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-main">

        <!-- GREETING -->
        <div class="dash-greeting">
            <div>
                <h2>Good morning, <?php echo htmlspecialchars($user_name); ?>.</h2>
                <p class="muted">You have <?php echo $total_bookings; ?> booking(s) on this account.</p>
            </div>
            <div class="dash-actions">
                <a href="#" class="btn-analytics">View Analytics</a>
                <a href="services.php" class="btn-green">+ Service</a>
            </div>
        </div>

        <!-- STATS CARDS -->
        <div class="stats-grid">

            <div class="stat-card green-tint">
                <div class="stat-icon">💰</div>
                <p class="stat-label">Monthly Earnings (This Month)</p>
                <h3 class="stat-value">
                    R<?php echo number_format($total_spent, 2); ?>
                </h3>
            </div>

            <div class="stat-card pink-tint">
                <div class="stat-icon">👥</div>
                <p class="stat-label">Total Bookings</p>
                <h3 class="stat-value"><?php echo $total_bookings; ?></h3>
            </div>

            <div class="stat-card olive-tint">
                <div class="stat-icon">⭐</div>
                <p class="stat-label">Avg. Rating</p>
                <h3 class="stat-value">4.92</h3>
            </div>

        </div>

        <!-- BOTTOM SECTION -->
        <div class="dash-bottom">

            <!-- UPCOMING BOOKINGS -->
            <div class="dash-bookings">
                <h4>Upcoming Bookings <span class="dot-green">●</span></h4>

                <?php
                // Reset result pointer to show bookings
                mysqli_data_seek($bookings_result, 0);

                if (mysqli_num_rows($bookings_result) > 0) {
                    while ($booking = mysqli_fetch_assoc($bookings_result)) {
                        // Determine status badge color
                        $status     = $booking['status'] ?? 'pending';
                        $badge_class = ($status == 'confirmed') ? 'badge-confirmed' : 'badge-pending';

                        echo "<div class='booking-row'>";
                        echo "<div class='booking-thumb'>📋</div>";
                        echo "<div class='booking-info'>";
                        echo "<strong>" . htmlspecialchars($booking['title']) . "</strong>";
                        echo "<span class='booking-date'>• " . $booking['date'] . " " . $booking['time'] . "</span>";
                        echo "</div>";
                        echo "<span class='price-tag'>R" . number_format($booking['price'], 2) . "</span>";
                        echo "<span class='status-badge $badge_class'>" . strtoupper($status) . "</span>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='muted' style='padding:20px 0;'>No bookings yet. <a href='services.php' class='view-all'>Browse services →</a></p>";
                }
                ?>
            </div>

            <!-- RECENT MESSAGES (static for now) -->
            <div class="dash-messages">
                <div class="messages-header">
                    <h4>Recent Messages</h4>
                    <a href="#" class="view-all">See all</a>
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
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>