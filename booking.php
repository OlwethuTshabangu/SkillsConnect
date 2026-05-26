<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';
include 'lang.php';

// Check that a service was selected via the URL
if (!isset($_GET['service_id'])) {
    die("No service selected. Please go back and choose a service.");
}

$service_id = intval($_GET['service_id']);
$user_id    = $_SESSION['user_id'];

// Fetch the service from the database
$sql     = "SELECT * FROM services WHERE service_id = $service_id";
$result  = mysqli_query($conn, $sql);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    die("Service not found.");
}

$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date    = mysqli_real_escape_string($conn, $_POST['date']);
    $time    = mysqli_real_escape_string($conn, $_POST['time']);
    $user_id = 1;

    if (empty($date) || empty($time)) {
        $error = "Please select both a date and a time slot.";
    } else {
        $insert = "INSERT INTO bookings (date, time, user_id, service_id) 
                   VALUES ('$date', '$time', $user_id, $service_id)";

        if (mysqli_query($conn, $insert)) {
            // Redirect to payment page after booking is saved
            header("Location: payment.php?service_id=" . $service_id);
            exit();
        } else {
            $error = "Booking failed: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book a Service - SkillsConnect</title>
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
        <a href="services.php" class="active">Services</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>
    <div class="nav-right">
        <i class="fa fa-search search-icon"></i>
        <a href="register.php" class="btn-green">Start Selling</a>
    </div>
</nav>

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="index.php">Explore</a> ›
    <a href="services.php">Services</a> ›
    <span>Booking</span>
</div>

<div class="booking-layout">

    <!-- LEFT SIDE -->
    <div class="booking-left">
        <h3 class="confirm-title"><?php echo $lang['confirm']; ?></h3>

        <!-- SERVICE SUMMARY BOX -->
        <div class="booking-service-box">
            <img
                src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=200"
                alt="Service"
                class="booking-service-img"
            >
            <div class="booking-service-info">
                <h4><?php echo htmlspecialchars($service['title']); ?></h4>
                <p><?php echo htmlspecialchars($service['description']); ?></p>
            </div>
        </div>

        <?php if ($error): ?>
            <p class="error-msg"><?php echo $error; ?></p>
        <?php endif; ?>

        <!-- BOOKING FORM -->
        <form method="POST" action="booking.php?service_id=<?php echo $service_id; ?>" id="bookingForm">

            <!-- DATE AND TIME -->
            <h4 class="section-title"><?php echo $lang['select_date']; ?></h4>

            <div class="calendar-time-row">

                <!-- CALENDAR -->
                <div class="calendar-box">
                    <div class="calendar-header">
                        <button type="button" onclick="prevMonth()">‹</button>
                        <span id="calMonthYear"></span>
                        <button type="button" onclick="nextMonth()">›</button>
                    </div>
                    <div class="calendar-days-header">
                        <span>SU</span><span>MO</span><span>TU</span>
                        <span>WE</span><span>TH</span><span>FR</span><span>SA</span>
                    </div>
                    <div class="calendar-days" id="calDays"></div>
                    <input type="hidden" name="date" id="selectedDate">
                </div>

                <!-- TIME SLOTS -->
                <div class="timeslots-box">
                    <p class="slots-title">Available Slots</p>
                    <div class="timeslots-grid">
                        <button type="button" class="slot-btn" onclick="selectSlot(this, '09:00')">09:00 AM</button>
                        <button type="button" class="slot-btn" onclick="selectSlot(this, '11:30')">11:30 AM</button>
                        <button type="button" class="slot-btn" onclick="selectSlot(this, '14:00')">14:00 PM</button>
                        <button type="button" class="slot-btn" onclick="selectSlot(this, '16:30')">16:30 PM</button>
                    </div>
                    <input type="hidden" name="time" id="selectedTime">
                </div>

            </div>

            <!-- PROJECT DETAILS -->
            <h4 class="section-title" style="margin-top:28px;"><?php echo $lang['project_details']; ?></h4>
            <textarea
                class="project-notes"
                placeholder="Describe your needs, specific requirements, or any concerns..."
                name="notes"
            ></textarea>

            <!-- Hidden submit triggered by sidebar button -->
            <button type="submit" id="submitBtn" style="display:none;"></button>

        </form>
    </div>

    <!-- RIGHT SIDE — BOOKING SUMMARY -->
    <div class="booking-summary">
        <h4><?php echo $lang['booking_summary']; ?></h4>

        <div class="summary-row">
            <span><?php echo htmlspecialchars($service['title']); ?></span>
            <span>R<?php echo number_format($service['price'], 2); ?></span>
        </div>
        <p class="muted" style="font-size:0.8rem; margin-bottom:16px;"><?php echo $lang['single_session']; ?></p>

        <div class="summary-total">
            <span><?php echo $lang['total']; ?></span>
            <strong>R<?php echo number_format($service['price'], 2); ?></strong>
        </div>

        <div class="payment-method">
        <span>&#128274; Secured by PayFast</span>
    </div>

    <!-- Replace the button with this: -->

    <?php if (isset($_SESSION['user_id'])): ?>
    
        <button type="button" class="btn-auth"
            onclick="document.getElementById('submitBtn').click()"> 
            <?php echo $lang['confirm']; ?> &#8594;  
        </button>
        <?php else: ?>
            <a href="login.php?msg=Please log in to confirm your booking"
            class="btn-auth"><i class="fa fa-plus"></i>
            Login to Confirm &#8594;
        </a>
        <?php endif; ?>

        <a href="services.php" class="cancel-link">Cancel</a>

        <div class="purchase-protection">
            <span class="protect-icon">✓</span>
            <p>Purchase Protection: 100% Refund if the service is not delivered as described.</p>
        </div>
    </div>

</div>

<!-- FOOTER -->
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> SkillsConnect All Rights Reserved</p>
</footer>

<script src="script.js"></script>
</body>
</html>