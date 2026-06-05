<?php
session_start();
include 'config.php';
include 'lang.php';

// Must be logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch services this user has listed
$sql    = "SELECT * FROM services WHERE user_id = $user_id";
$result = mysqli_query($conn, $sql);

// Handle delete service
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM services WHERE service_id = $delete_id AND user_id = $user_id");
    header("Location: my_services.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Services - SkillsConnect</title>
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
        <a href="dashboard.php"><?php echo $lang['dashboard']; ?></a>
        <a href="profile.php"><?php echo $lang['profile']; ?></a>
    </div>
    <div class="nav-right">
        <?php include 'language_switcher.php'; ?>
        <a href="add_service.php" class="btn-green">
            <?php echo $lang['start_selling']; ?>
        </a>
    </div>
</nav>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="dashboard-sidebar">
        <div class="dash-user">
            <div class="dash-avatar">
                <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
            </div>
            <span class="dash-username">
                <?php echo htmlspecialchars($_SESSION['name']); ?>
            </span>
        </div>


        <nav class="dash-nav">
            <a href="dashboard.php" class="dash-link">
                <i class="fa fa-chart-pie dash-icon"></i>
                <?php echo $lang['overview']; ?>
            </a>
            <a href="my_bookings.php" class="dash-link">
                <i class="fa fa-calendar dash-icon"></i>
                <?php echo $lang['my_bookings']; ?>
            </a>
            <a href="my_services.php" class="dash-link active">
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

        <div class="dash-greeting">
            <div>
                <h2>My Services</h2>
                <p class="muted">Services you have listed on SkillsConnect</p>
            </div>
            <a href="add_service.php" class="btn-green">
                <i class="fa fa-plus"></i> Add New Service
            </a>
        </div>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="services-grid">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="service-card">
                        <div class="service-card-body">
                            <h4 class="service-title">
                                <?php echo htmlspecialchars($row['title']); ?>
                            </h4>
                            <p class="card-desc">
                                <?php echo htmlspecialchars($row['description']); ?>
                            </p>
                            <div class="service-card-footer">
                                <span class="price">
                                    R<?php echo number_format($row['price'], 2); ?>
                                </span>
                                <a href="my_services.php?delete=<?php echo $row['services_id']; ?>"
                                   class="btn-danger"
                                   onclick="return confirm('Delete this service?')">
                                    <i class="fa fa-trash"></i> Delete
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p class="muted" style="padding:20px 0;">
                You have not listed any services yet.
                <a href="add_service.php" class="view-all">Add one now &#8594;</a>
            </p>
        <?php endif; ?>

    </main>
</div>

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