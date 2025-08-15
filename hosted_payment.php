<?php
require 'vendor/autoload.php';

use net\authorize\api\contract\v1 as Anet;
use net\authorize\api\controller as AnetController;
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Your Authorize.Net API credentials
$apiLoginId = "	3Q43X7ny6WZ";
$transactionKey = "aKE2ex9puMQU";
$merchantAuthentication = new Anet\MerchantAuthenticationType();
$merchantAuthentication->setName("3Q43X7ny6WZ");
$merchantAuthentication->setTransactionKey("66y2dNC9k6U4H9tQ");

// ✅ Create the request object
$request = new Anet\GetHostedPaymentPageRequest();
$request->setMerchantAuthentication($merchantAuthentication);
$request->setTransactionRequest(getTransactionRequest());

// ✅ Set Hosted Payment Settings (Fix for the error)
$settings = [
    "hostedPaymentReturnOptions" => [
        "settingName" => "showReceipt",
        "settingValue" => "false"
    ],
    "hostedPaymentButtonOptions" => [
        "settingName" => "text",
        "settingValue" => "Pay Now"
    ]
];

$hostedPaymentSettings = [];
foreach ($settings as $key => $value) {
    $setting = new Anet\SettingType();
    $setting->setSettingName($value["settingName"]);
    $setting->setSettingValue($value["settingValue"]);
    $hostedPaymentSettings[] = $setting;
}

$request->setHostedPaymentSettings($hostedPaymentSettings);

// ✅ Execute the request
$controller = new AnetController\GetHostedPaymentPageController($request);
$response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

if ($response !== null && $response->getMessages()->getResultCode() == "Ok") {
    echo "Payment form URL: " . $response->getToken();
} else {
    echo "Error: " . $response->getMessages()->getMessage()[0]->getText();
}

// ✅ Function to create a transaction request
function getTransactionRequest()
{
    $transactionRequestType = new Anet\TransactionRequestType();
    $transactionRequestType->setTransactionType("authCaptureTransaction");
    $transactionRequestType->setAmount("10.00"); // Set your amount

    $order = new Anet\OrderType();
    $order->setInvoiceNumber("123456");
    $order->setDescription("Test Payment");

    $transactionRequestType->setOrder($order);

    return $transactionRequestType;
}
?>
