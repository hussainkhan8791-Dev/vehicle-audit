<?php


// require 'vendor/autoload.php'; // Ensure PayPal SDK is included if needed

// error_reporting(E_ALL);
// ini_set('display_errors', 1);
// header('Content-Type: application/json');

// // Get JSON input
// $inputData = file_get_contents("php://input");
// $data = json_decode($inputData, true);

// // Log request for debugging (optional)
// file_put_contents("paypal_log.txt", date("Y-m-d H:i:s") . " - Received: " . $inputData . "\n", FILE_APPEND);

// // Validate received data
// if (!isset($data['id']) || empty($data['id'])) {
//     echo json_encode(['success' => false, 'error' => 'Invalid PayPal Response']);
//     exit;
// }

// // PayPal Order ID
// $paypal_order_id = $data['id'];

// // 🚀 **TODO:** Store transaction details in your database here (if required)

// // Send success response
// echo json_encode(['success' => true, 'transaction_id' => $paypal_order_id]);
// exit;

require 'vendor/autoload.php'; // Ensure PayPal SDK is included if needed

error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// Get JSON input from PayPal & form
$inputData = file_get_contents("php://input");
$data = json_decode($inputData, true);

// Log request for debugging (optional)
file_put_contents("paypal_log.txt", date("Y-m-d H:i:s") . " - Received: " . $inputData . "\n", FILE_APPEND);

// Validate PayPal response
if (!isset($data['id']) || empty($data['id'])) {
    echo json_encode(['success' => false, 'error' => 'Invalid PayPal Response']);
    exit;
}

// Extract PayPal & form data
$paypal_order_id = $data['id'];
$name = $data['name'] ?? '';
$vin = $data['vin'] ?? '';
$phone = $data['phone'] ?? '';
$email = $data['email'] ?? '';
$amount = $data['amount'] ?? '';
$currency = $data['currency'] ?? '';

// Log form data
file_put_contents("paypal_log.txt", date("Y-m-d H:i:s") . " - Form Data: Name: $name, VIN: $vin, Phone: $phone, Email: $email, Amount: $amount, Currency: $currency \n", FILE_APPEND);

// Validate email before sending
if (empty($email)) {
    echo json_encode(['success' => false, 'error' => 'Missing email address']);
    exit;
}

// 📧 **Send Confirmation Email**
$to ="info@epicvincheck.com";
$subject = "Payment Confirmation - Thank You!";
$headers = "From: info@epicvincheck.com\r\n";
$headers .= "Reply-To: info@epicvincheck.com\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

// Email message
$message = "
<html>
<head>
    <title>Payment Confirmation</title>
</head>
<body>
    <h2>Thank you for your payment, $name!</h2>
    <p>Your transaction has been successfully processed.</p>
    <p><strong>Transaction ID:</strong> $paypal_order_id</p>
     <p><strong>Email:</strong> $email</p>
    <p><strong>VIN:</strong> $vin</p>
    <p><strong>Phone:</strong> $phone</p>
    <p><strong>Amount:</strong> $currency $amount</p>
    <p>If you have any questions, feel free to contact us.</p>
    <p>Best Regards,<br>Your Company Name</p>
</body>
</html>";

// Send email
$mailSent = mail($to, $subject, $message, $headers);

// Log email status
file_put_contents("paypal_log.txt", date("Y-m-d H:i:s") . " - Email Status: " . ($mailSent ? "Success" : "Failed") . "\n", FILE_APPEND);

// Send response back
echo json_encode([
    'success' => true,
    'transaction_id' => $paypal_order_id,
    'email_sent' => $mailSent ? 'success' : 'failed'
]);
exit;

?>
