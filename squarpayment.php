<?php
require 'vendor/autoload.php'; // Load Square SDK

use Square\SquareClient;
use Square\Exceptions\ApiException;
use Square\Models\CreatePaymentRequest;
use Square\Models\Money;

 // Replace with your Square Sandbox Access Token

$squareClient = new SquareClient([
    'accessToken' => 'EAAAl4J36nk2WLdcm3kukFvfH4YTKExKTV2FEN5xkcMJYzQrA5sL3jRf6cDlQ-Iz',
    'environment' => 'sandbox' // Use 'production' for live payments
]);

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);
$token = $data['token'];
$amount = $data['amount'];
$currency = $data['currency'];

if (!$token || !$amount || !$currency) {
    echo json_encode(['success' => false, 'error' => 'Missing payment details']);
    exit;
}

$paymentsApi = $squareClient->getPaymentsApi();

$money = new Money();
$money->setAmount($amount); // Amount in cents (e.g., 1000 = $10.00)
$money->setCurrency($currency);

$paymentRequest = new CreatePaymentRequest($token, uniqid(), $money);

try {
    $response = $paymentsApi->createPayment($paymentRequest);
    if ($response->isSuccess()) {
        echo json_encode(['success' => true, 'payment_id' => $response->getResult()->getPayment()->getId()]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Payment failed.']);
    }
} catch (ApiException $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>
