<?php
require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_51Qw50AHll8gbbcQHcC6f75h1ElLWTBQtR74Z2TG6CEosSOrtDAg2eGYT4RvsdiMo5oqJeJefdiE8UG5QUUfHeQmc007SMTZ1FS'); // Replace with your Secret Key

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

try {
    $paymentIntent = \Stripe\PaymentIntent::create([
        'amount' => $data['amount'], // Amount in cents (e.g., £42.90 = 4290)
        'currency' => $data['currency'], // Currency
        'payment_method' => $data['payment_method'],
        'confirm' => true, // Automatically confirm payment
        'automatic_payment_methods' => [
            'enabled' => true,   // Enable automatic payment methods
            'allow_redirects' => 'never' // Prevents redirects
        ]
    ]);

    echo json_encode(['success' => true, 'payment_id' => $paymentIntent->id]);
} catch (\Stripe\Exception\CardException $e) {
    echo json_encode(['success' => false, 'error' => $e->getError()->message]);
} catch (\Stripe\Exception\ApiErrorException $e) {
    echo json_encode(['success' => false, 'error' => 'Stripe API error: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => 'Server error: ' . $e->getMessage()]);
}