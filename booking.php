<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';
include 'lang.php';

// Authenticate the session safely
$user_id = $_SESSION['user_id'] ?? null;

// Check that a service was selected via the URL
if (!isset($_GET['service_id'])) {
    die("No service selected. Please go back and choose a service.");
}

$service_id = intval($_GET['service_id']);

// Fetch the service from the database using a Prepared Statement
$sql = "SELECT * FROM services WHERE service_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $service_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    die("Service not found.");
}

$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Force a login check upon submitting the form
    if (!$user_id) {
        header("Location: login.php?msg=Please log in to confirm your booking");
        exit();
    }

    $date  = $_POST['date'] ?? '';
    $time  = $_POST['time'] ?? '';
    // If notes are empty, store empty string instead of NULL
    $notes = !empty($_POST['notes']) ? $_POST['notes'] : '';


    if (empty($date) || empty($time)) {
        $error = "Please select both a date and a time slot.";
    } else {
        // Updated query including the optional notes column
        $insert = "INSERT INTO bookings (date, time, user_id, service_id, status, notes) VALUES (?, ?, ?, ?, 'pending', ?)";
        $insert_stmt = mysqli_prepare($conn, $insert);
        mysqli_stmt_bind_param($insert_stmt, "ssiis", $date, $time, $user_id, $service_id, $notes);

        if (mysqli_stmt_execute($insert_stmt)) {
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
            src="img/<?php echo htmlspecialchars($service['image'] ?? 'default.jpg'); ?>" 
            alt="<?php echo htmlspecialchars($service['title'] ?? 'Service'); ?>" 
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

            <!-- Notes -->
            <h4 class="section-title" style="margin-top:28px;">   
            Extra Notes <span style="color:#7a6652; font-size:0.82rem; font-weight:normal;">(Optional)</span>
        </h4>
        <textarea
        class="project-notes"
        placeholder="Any extra notes or special requirements for the provider..."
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
            <i class="fa fa-lock" style="color:#A44A3F;"></i>    
            <span>Secured by PayFast</span>
        </div>


    <?php if (isset($_SESSION['user_id'])): ?>
    
        <button type="button" class="btn-auth"
            onclick="document.getElementById('submitBtn').click()"> 
            <?php echo $lang['confirm']; ?> &#8594;  
        </button>
        <?php else: ?>
            <a href="login.php?msg=Please log in to confirm your booking"
            class="btn-auth">
            Confirm &#8594;
        </a>
        <?php endif; ?>

        <a href="services.php" class="cancel-link">Cancel</a>

        <div class="purchase-protection">
            <i class="fa fa-check-circle protect-icon"></i>
            <p>Purchase Protection: 100% Refund if the service is not delivered as described.</p>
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