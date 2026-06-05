<?php
session_start();
include '../config.php';

// Only allow admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Handle delete service
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM services WHERE service_id = $delete_id");
    header("Location: manage_services.php");
    exit();
}

// Get stats
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM services"))['t'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM bookings"))['t'];

// Fetch all services with provider
$sql    = "SELECT s.*, u.name as provider_name
           FROM services s
           JOIN users u ON s.user_id = u.user_id
           ORDER BY s.service_id";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Services - SkillsConnect Admin</title>
    <link rel="stylesheet" href="admin_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <div class="admin-logo-icon">SC</div>
            <div class="admin-logo-text">
                <h4>Admin Console</h4>
                <p>Management Suite</p>
            </div>
        </div>

        <nav class="admin-nav">
            <a href="admin_dashboard.php" class="admin-link">
                <i class="fa fa-chart-pie admin-icon"></i> Overview
            </a>
            <a href="manage_users.php" class="admin-link">
                <i class="fa fa-users admin-icon"></i> Manage Users
            </a>
            <a href="manage_services.php" class="admin-link active">
                <i class="fa fa-wrench admin-icon"></i> Manage Services
            </a>
            <a href="role_management.php" class="admin-link">
                <i class="fa fa-lock admin-icon"></i> Role Management
            </a>
        </nav>

        <a href="../logout.php" class="admin-link logout">
            <i class="fa fa-sign-out-alt admin-icon"></i> Logout
        </a>
    </aside>

    <!-- MAIN -->
    <div class="admin-main">

        <!-- TOP BAR -->
        <div class="admin-topbar">
            <div class="admin-topbar-left">
                <span class="admin-topbar-title">SkillsConnect Admin</span>
                <div class="admin-search">
                    <i class="fa fa-search"></i>
                    <input type="text" placeholder="Search services...">
                </div>
            </div>
            <div class="admin-topbar-right">
                <i class="fa fa-bell admin-topbar-icon"></i>
                <i class="fa fa-cog admin-topbar-icon"></i>
                <div class="admin-user-badge">
                    <div class="admin-avatar">
                        <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
                    </div>
                    <?php echo htmlspecialchars($_SESSION['name']); ?>
                </div>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="admin-content">

            <div class="admin-page-header">
                <div>
                    <h1>Manage Services</h1>
                    <p>Monitor, approve and remove services listed on the platform.</p>
                </div>
                <div style="display:flex; gap:10px;">
                    <button class="btn-admin-outline">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                    <a href="../add_service.php" class="btn-admin-green">
                        <i class="fa fa-plus"></i> Feature Service
                    </a>
                </div>
            </div>

            <!-- STATS -->
            <div class="admin-stats-grid">
                <div class="admin-stat-card">
                    <p class="admin-stat-label">Total Active Services</p>
                    <h2 class="admin-stat-value"><?php echo $total_services; ?></h2>
                </div>
                <div class="admin-stat-card">
                    <p class="admin-stat-label">Pending Approval</p>
                    <h2 class="admin-stat-value">3</h2>
                </div>
                <div class="admin-stat-card">
                    <p class="admin-stat-label">Reported Services</p>
                    <h2 class="admin-stat-value" style="color:#c0392b;">1</h2>
                </div>
                <div class="admin-stat-card">
                    <p class="admin-stat-label">Upcoming Bookings</p>
                    <h2 class="admin-stat-value"><?php echo $total_bookings; ?></h2>
                </div>
            </div>

            <!-- SERVICES GRID -->
            <div class="admin-services-grid">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {

                        $title_lower = strtolower($row['title']);

                        if (strpos($title_lower, 'math') !== false || strpos($title_lower, 'tutor') !== false) {
                            $img    = "../img/math_tutor.jpg";
                            $rating = "5.0";
                        } elseif (strpos($title_lower, 'garden') !== false) {
                            $img    = "../img/gardening.jpg";
                            $rating = "4.6";
                        } elseif (strpos($title_lower, 'web') !== false) {
                            $img    = "../img/web_dev.jpg";
                            $rating = "4.9";
                        } elseif (strpos($title_lower, 'house') !== false || strpos($title_lower, 'clean') !== false) {
                            $img    = "../img/cleaning.jpg";
                            $rating = "4.9";
                        } elseif (strpos($title_lower, 'hair') !== false) {
                            $img    = "../img/braiding.jpg";
                            $rating = "4.7";
                        }elseif (strpos($title_lower, 'sew') !== false) {
                            $img    = "../img/sewing.jpg";
                            $rating = "4.8";
                        } elseif (strpos($title_lower, 'graphic') !== false) {
                            $img    = "../img/graphic_design.jpg";
                            $rating = "5.0";
                        } else {
                            $img    = "../img/community.jpg";
                            $rating = "4.5";
                        }

                        $parts    = explode(' ', $row['provider_name']);
                        $initials = strtoupper(substr($parts[0], 0, 1));
                        if (isset($parts[1])) {
                            $initials .= strtoupper(substr($parts[1], 0, 1));
                        }

                        echo "
                        <div class='admin-service-card'>
                            <img src='$img' alt='" . htmlspecialchars($row['title']) . "'>
                            <div class='admin-service-card-body'>
                                <h4>" . htmlspecialchars($row['title']) . "</h4>
                                <p>" . htmlspecialchars($row['description']) . "</p>
                                <div class='admin-service-provider'>
                                    <div class='admin-service-provider-avatar'>$initials</div>
                                    <span>" . htmlspecialchars($row['provider_name']) . "</span>
                                    <span class='admin-service-rating'>
                                        <i class='fa fa-star' style='color:#f0a500;'></i> $rating
                                    </span>
                                </div>
                                <a href='manage_services.php?delete=" . $row['service_id'] . "'
                                   class='btn-danger'
                                   onclick=\"return confirm('Delete this service?')\">
                                    <i class='fa fa-trash'></i> Delete
                                </a>
                            </div>
                        </div>";
                    }
                }
                ?>
            </div>

        </div>

        <footer class="admin-footer">
    <div class="footer-content">
        <div class="footer-brand">
            <span class="footer-logo">SkillsConnect</span>
            <p>&copy; <?php echo date('Y'); ?> SkillsConnect. Crafted with heritage and care. All Rights Reserved.</p>
        </div>
        <div class="footer-links">
            <a href="../about.php">About Us</a>
            <a href="../terms.php">Terms of Service</a>
            <a href="../privacy.php">Privacy Policy</a>
            <a href="../contact.php">Contact Support</a>
        </div>
    </div>
</footer>


    </div>
</div>

</body>
</html>