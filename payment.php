<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'config.php';
include 'lang.php';

$service_id = isset($_GET['service_id']) ? intval($_GET['service_id']) : 0;

if ($service_id == 0) {
    die("No service selected.");
}

$sql     = "SELECT * FROM services WHERE service_id = $service_id";
$result  = mysqli_query($conn, $sql);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    die("Service not found.");
}

$merchant_id  = "10048345";
$merchant_key = "vm44xe3no629h";
$amount       = number_format($service['price'], 2, '.', '');
$item_name    = htmlspecialchars($service['title']);
$return_url = "https://skillsconnect.infinityfreeapp.com/payment_success.php";
$cancel_url = "https://skillsconnect.infinityfreeapp.com/services.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment - SkillsConnect</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" 
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<nav class="navbar">
    <span class="logo">SkillsConnect</span>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="services.php">Services</a>
    </div>
</nav>

<div class="booking-wrapper">
    <h2>Complete Payment</h2>

    <div class="service-info-box">
        <h3><?php echo $service['title']; ?></h3>
        <p><?php echo $service['description']; ?></p>
        <p><strong>Amount: R<?php echo $amount; ?></strong></p>
    </div>

    <div class="booking-form-card">
        <p style="color:#555; margin-bottom:20px; font-size:0.9rem;">
            You will be redirected to PayFast sandbox to complete your test payment.
            No real money will be charged.
        </p>

        <form action="https://sandbox.payfast.co.za/eng/process" method="POST">
            <input type="hidden" name="merchant_id"  value="<?php echo $merchant_id; ?>">
            <input type="hidden" name="merchant_key" value="<?php echo $merchant_key; ?>">
            <input type="hidden" name="return_url"   value="<?php echo $return_url; ?>">
            <input type="hidden" name="cancel_url"   value="<?php echo $cancel_url; ?>">
            <input type="hidden" name="amount"       value="<?php echo $amount; ?>">
            <input type="hidden" name="item_name"    value="<?php echo $item_name; ?>">

            <button type="submit" class="btn-submit">
                Pay R<?php echo $amount; ?> via PayFast →
            </button>
        </form>

        <a href="services.php" class="back-link">← Cancel and go back</a>
    </div>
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

</body>
</html>