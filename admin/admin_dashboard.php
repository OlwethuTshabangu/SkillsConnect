<?php
session_start();
include '../config.php';

// Only allow admin access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Get real counts from database
$total_users    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM services"))['total'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM bookings"))['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - SkillsConnect</title>
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <div class="admin-logo">
            <div class="admin-logo-icon">✕</div>
            <div class="admin-logo-text">
                <h4>Admin Console</h4>
                <p>Management Suite</p>
            </div>
        </div>

        <nav class="admin-nav">
            <a href="admin_dashboard.php" class="admin-link active">
                <i class="fa fa-chart-pie admin-icon"></i> Overview
            </a>
            <a href="manage_users.php" class="admin-link">
                <i class="fa fa-users admin-icon"></i> Manage Users
            </a>
            <a href="manage_services.php" class="admin-link">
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
                    <i class="fa fa-search search-icon"></i>
                    <input type="text" placeholder="Search analytics or users...">
                </div>
            </div>
            <div class="admin-topbar-right">
                <i class="fa fa-bell admin-topbar-icon"></i>
                <i class="fa fa-cog admin-topbar-icon"></i>
                <div class="admin-avatar">
                <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
            </div>
            </div>
        </div>

        <!-- CONTENT -->
        <div class="admin-content">

            <!-- PAGE HEADER -->
            <div class="admin-page-header">
                <div>
                    <h1>Welcome, Admin</h1>
                    <p>Provides a summary of platform activity, including total users, services, and bookings.</p>
                </div>
            </div>

            <!-- STATS CARDS -->
            <div class="admin-stats-grid">

                <div class="admin-stat-card">
                    <div class="admin-stat-icon">👥</div>
                    <p class="admin-stat-label">Total Users</p>
                    <h2 class="admin-stat-value"><?php echo $total_users; ?></h2>
                </div>

                <div class="admin-stat-card">
                    <div class="admin-stat-icon">🛠</div>
                    <p class="admin-stat-label">Services</p>
                    <h2 class="admin-stat-value"><?php echo $total_services; ?></h2>
                </div>

                <div class="admin-stat-card green">
                    <div class="admin-stat-icon">📅</div>
                    <p class="admin-stat-label">Monthly Bookings</p>
                    <h2 class="admin-stat-value"><?php echo $total_bookings; ?></h2>
                </div>

            </div>

        </div>

        <!-- FOOTER -->
        <footer class="admin-footer">
            <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
        </footer>

    </div>
</div>

</body>
</html>