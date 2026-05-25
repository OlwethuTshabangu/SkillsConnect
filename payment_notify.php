<?php
// PayFast sends a notification here after payment
// For sandbox testing this just needs to exist and return 200 OK
// In a live site you would verify the payment and update your database here

include 'config.php';

// Log that a payment notification was received
// You can expand this later to update a bookings status column
http_response_code(200);
?>