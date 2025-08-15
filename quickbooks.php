<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require __DIR__ . '/vendor/autoload.php';
use QuickBooksOnline\API\DataService\DataService;
use QuickBooksOnline\API\Facades\Customer;
use QuickBooksOnline\API\Facades\Payment;

// // Get JSON data from request
// // $data = json_decode(file_get_contents("php://input"), true);

// // QuickBooks API Credentials
// $clientID = "ABVu8adHgPwsig2Xgn2jokVKb62Ac58xKaXqzAhzoFDYkdbtlU";
// $clientSecret = "JDEXsk0T7EDtfkcrCNDRkhnfPsXUxqE04aFx4ViU";
// $accessToken = "eyJhbGciOiJkaXIiLCJlbmMiOiJBMTI4Q0JDLUhTMjU2IiwieC5vcmciOiJIMCJ9..6u3u6nD8_lIVX-q7ktq7uw.iwt0lyp8D5AUMjCe56Y0mtUMas8Mg6svUYyFfi97SGMVsHOh-aFeywpKK80-zraZkN-EGqf_dUOLV7BYT3VRpzCJa1C7tuetMz5EdUnMjhdSOij_8XchCBkNtzoixn9GAVyWI8ZVQ3yzlE-8_I96ZZLtI465zC1HYxtxhfkRCFZ0M1SYswkMzjNh-BYvcaej_B6wtXL5cB0MA1oEGRSkLxVlMdkkJEgcv4LYUcBc5WuhRMTF4Klxhv66YvckTewq1zV0KezMSG_Yr5bq1VNQQoaSxqBoCP2atBNsEeNbVAhbStaZ65cOqw-D-GbP-eAqtF3TZQjMrCcQ272VOMeIA4HLgM6JuTD1Rn0MmxcE_xUqIWTy_euGAZ9qU8JhTZEA_cqneiYnoYJDKm3DCdCXQxcr64S0Ri4mXyOl2xDXKNMVDRapIIAU85nRvtyCS8IMleg1x3SYIinZAHHGig5TU-NVuZXTf9du61ks6RRcCP1iUuGU5wSQ-iqtfrQ0cp-ojd07oCGQGZbDo5qM_yVnTYP2W01knL1a2snKQQ0vit1Ta9A-TFP2JJhC-WYof6aqcKqKf3Sc-muEzFdaFFYtLRSJxex52bKd6KcpCf8wM0yotVHknrPx5UPI6WB__DUh.n8j55ldXAOZwwMaLf6yY5w"; // Get this from OAuth
// $realmID = "9341454435984913"; // Your QuickBooks Company ID



// // Configure QuickBooks API
// $dataService = DataService::Configure([
//     'auth_mode' => 'oauth2',
//     'ClientID' => $clientID,
//     'ClientSecret' => $clientSecret,
//     'accessTokenKey' => $accessToken,
//      'RedirectURI' => 'https://developer.intuit.com/v2/OAuth2Playground/RedirectUrl',
//     'QBORealmID' => $realmID,
//     'scope' => 'com.intuit.quickbooks.payment',
//     'baseUrl' => 'development'
// ]);

// // Step 1: Handle OAuth2 Authorization
// if (isset($_GET['code'])) {
//     // If there's an authorization code (user authorized)
//     $authCode = $_GET['code'];

//     // Step 2: Exchange authorization code for access token
//     $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
//     $accessTokenObj = $OAuth2LoginHelper->exchangeAuthorizationCodeForToken($authCode, 'https://developer.intuit.com/v2/OAuth2Playground/RedirectUrl');
//     $accessToken = $accessTokenObj->getAccessToken();

//     // Save access token (for your API calls later)
//     // Optionally, store this in a session or database.
//     $_SESSION['access_token'] = $accessToken;

//     echo "OAuth success! You can now create customers and process payments.";
// }
$OAuthUrl = "https://appcenter.intuit.com/connect/oauth2?" .
    "client_id=ABVu8adHgPwsig2Xgn2jokVKb62Ac58xKaXqzAhzoFDYkdbtlU" .
    "&scope=com.intuit.quickbooks.payment" .
    "&redirect_uri=https://developer.intuit.com/v2/OAuth2Playground/RedirectUrl" .
    "&response_type=code" .
    "&state=NMENC";
// Step 3: Redirect user to QuickBooks for OAuth if no code is received yet

    // OAuth login URL
  
    exit();

// Step 4: Create a customer after authentication
if (isset($_SESSION['access_token'])) {
    // Customer data (Example)
    $customerData = [
        "DisplayName" => "John Doe",
        "PrimaryEmailAddr" => [
            "Address" => "john.doe@example.com"
        ],
        "PrimaryPhone" => [
            "FreeFormNumber" => "(123) 456-7890"
        ],
        "BillAddr" => [
            "Line1" => "1234 Main St",
            "City" => "Hometown",
            "CountrySubDivisionCode" => "CA",
            "PostalCode" => "12345"
        ]
    ];

    // Add customer using QuickBooks SDK
    $newCustomer = $dataService->Add(QuickBooksOnline\API\Facades\Customer::create($customerData));

    if ($newCustomer) {
        echo "Customer added successfully: " . $newCustomer->Id . "<br>";

        // Step 5: Process Payment (sandbox test)
        $paymentData = [
            'amount' => 50.00, // Amount to charge
            'currency' => 'USD', // Currency type
            'card' => [
                'name' => 'John Doe',
                'number' => '4111111111111111', // Test credit card number
                'expMonth' => '12',
                'expYear' => '2026',
                'cvc' => '123'
            ]
        ];

        // Process payment using QuickBooks API
        $ch = curl_init('https://sandbox.api.intuit.com/quickbooks/v4/payments/charges');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer " . $_SESSION['access_token'], // OAuth access token
            "Content-Type: application/json"
        ]);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($paymentData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        // Output the response (for debugging)
        if ($response) {
            echo "Payment processed successfully!";
        } else {
            echo "Error processing payment.";
        }
    } else {
        echo "Error adding customer.";
    }
}

// $OAuth2LoginHelper = $dataService->getOAuth2LoginHelper();
// $authUrl = $OAuth2LoginHelper->getAuthorizationCodeURL();

// // Redirect the user to QuickBooks for authentication
// header("Location: $authUrl");


// // echo json_encode(['received' => true, 'data' => $data]);
// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// // Process Payment
// if (empty($_POST['name']) || empty($_POST['vin']) || empty($_POST['phone']) || empty($_POST['email']) || empty($_POST['amount']) || empty($_POST['currency'])) {
//     echo json_encode(["success" => false, "error" => "Missing required fields"]);
//     exit;
// }

// // Extract data from the POST request
// $name = $_POST['name'];
// $vin = $_POST['vin'];
// $phone = $_POST['phone'];
// $email = $_POST['email'];
// $amount = $_POST['amount'];
// $currency = $_POST['currency'];
// // Log form data
// // Validate email before sending





// if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
//     echo json_encode([
//         'success' => false, 
//         'error' => 'Invalid or missing email address',
//         'received_data' => $data  // Log received data for debugging
//     ]);
//     exit;
// }
// // Create a new customer record in QuickBooks
// // $customerData = [
// //     "DisplayName" => $name,  // REQUIRED field
// //     "GivenName" => $name,
// //     "PrimaryEmailAddr" => ["Address" => $email],
// //     "PrimaryPhone" => ["FreeFormNumber" => $phone]
// // ];
// $customerData = [
//     "DisplayName" => "John Doe",
//     "PrimaryEmailAddr" => [
//         "Address" => "john.doe@example.com"
//     ],
//     "PrimaryPhone" => [
//         "FreeFormNumber" => "(123) 456-7890"
//     ],
//     "BillAddr" => [
//         "Line1" => "1234 Main St",
//         "City" => "Hometown",
//         "CountrySubDivisionCode" => "CA",
//         "PostalCode" => "12345"
//     ]
// ];
// // Add the customer to QuickBooks
// $newCustomer = $dataService->Add(Customer::create($customerData));

// if (!$newCustomer || isset($newCustomer->Fault)) {
//     echo json_encode([
//         "success" => false, 
//         "error" => "Customer creation failed",
//         "details" => $newCustomer ? json_encode($newCustomer) : "No response from QuickBooks"
//     ]);
//     exit;
// }


// // $paymentMethods = $dataService->Query("SELECT * FROM PaymentMethod");

// // Check if the query returns a valid result
// // if ($paymentMethods) {
// //     // Prepare PaymentMethodRef array
// //     $paymentMethodRefs = [];
// //     foreach ($paymentMethods as $method) {
// //         $paymentMethodRefs[] = ['value' => $method->Id];
// //     }
    
// if ($newCustomer) {
//     // Successfully created the customer, now create the payment link
    
//     // Step 2: Create a payment record in QuickBooks
//     $paymentData = Payment::create([
//         'TotalAmt' => $amount,  // Amount to be paid
//         'CustomerRef' => ['value' => $newCustomer->Id], 
//         'PaymentMethodRef' => ['value' => '1'], 
//     ]);

//     // Add the payment record to QuickBooks
//     $paymentLink = $dataService->Add($paymentData);

//     if ($paymentLink) {
//         // Successfully created the payment link, now send confirmation email
        
//         // Define transaction ID from payment (you might need to adjust based on actual response data)
//         $transactionID = $paymentLink->Id;  // Example of retrieving the payment ID for confirmation

//         // Send Confirmation Email to Customer
//         $to = $email;
//         $subject = "Payment Confirmation - Thank You!";
//         $headers = "From: info@epicvincheck.com\r\n";
//         $headers .= "Reply-To: info@epicvincheck.com\r\n";
//         $headers .= "Content-Type: text/html; charset=UTF-8\r\n";

//         // Email message
//         $message = "
//         <html>
//         <head>
//             <title>Payment Confirmation</title>
//         </head>
//         <body>
//             <h2>Thank you for your payment, $name!</h2>
//             <p>Your transaction has been successfully processed.</p>
//             <p><strong>Transaction ID:</strong> $transactionID</p>
//             <p><strong>Email:</strong> $email</p>
//             <p><strong>VIN:</strong> $vin</p>
//             <p><strong>Phone:</strong> $phone</p>
//             <p><strong>Amount:</strong> $currency $amount</p>
//             <p>If you have any questions, feel free to contact us.</p>
//             <p>Best Regards,<br>Your Company Name</p>
//         </body>
//         </html>";

//         // Send email
//         $mailSent = mail($to, $subject, $message, $headers);
        
//         // Log email status (optional for debugging)
//         file_put_contents("payment_log.txt", date("Y-m-d H:i:s") . " - Email Status: " . ($mailSent ? "Success" : "Failed") . "\n", FILE_APPEND);

//         // Step 3: Return payment link and success response
//         echo json_encode(['success' => true, 'payment_link' => $paymentLink->PaymentLink]);
//     } else {
//         echo json_encode(['success' => false, 'error' => 'Payment link creation failed']);
//     }
// } else {
//     echo json_encode(['success' => false, 'error' => 'Customer creation failed']);
// }
// }
// }else {
//     // If no payment methods were found, log the issue and return an error
//     file_put_contents("payment_log.txt", date("Y-m-d H:i:s") . " - Error fetching payment methods.\n", FILE_APPEND);
//     echo json_encode(['success' => false, 'error' => 'No payment methods found in QuickBooks']);
// }

?>
