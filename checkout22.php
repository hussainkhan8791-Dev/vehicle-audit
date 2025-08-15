<!DOCTYPE html>
<html lang="en">


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" type="image/x-icon" href="assets/images/fav.svg">
    <title>Epicvincheck - </title>
    <meta name="description" content="Your trusted source for expert healthcare services and car information. Providing personalized care, advanced treatments, and reliable car dealing to help you achieve better health.">
    <link rel="stylesheet" href="assets/css/plugins/plugins.css">
    <link rel="stylesheet" href="assets/css/plugins/magnifying-popup.css">
    <link rel="stylesheet" href="assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="assets/fonts/rt-icon.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <?php
$currency = isset($_POST['code']) ? $_POST['code'] : 'USD'; // Default to USD

if (!isset($_POST['price'])) {
    header("Location: country.php"); // Change to your actual country page URL
    exit();
}

?>
<script src="https://www.paypal.com/sdk/js?client-id=AeOHRxXy3ILecP_jrNJCFKjfbOK3Jhk4kS-Kp94ObrvDFykwV0WVJTlAnAgrFiwc9URhiHeP665Nyu-6&currency=<?php echo htmlspecialchars($currency); ?>"></script>

  <style>
      
              .number::-webkit-inner-spin-button,
.number::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Hide arrows for Firefox */
.number {
    -moz-appearance: textfield;
}
  </style>

</head>

<body class="cart-page">
   
    <div class="search-input-area">
        <div class="container">
            <div class="search-input-inner">
                <div class="input-div">
                    <input class="search-input autocomplete" type="text" placeholder="Search by keyword or #">
                    <button><i class="far fa-search"></i></button>
                </div>
            </div>
        </div>
        <div id="close" class="search-close-icon"><i class="far fa-times"></i></div>
    </div>
    <div id="anywhere-home">
    </div>
    <!-- progress area start -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" style="transition: stroke-dashoffset 10ms linear 0s; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
            </path>
        </svg>
    </div>
    <!-- progress area end -->
    <div class="rts-wrapper">
        <div class="rts-wrapper-inner">
            <!-- header area start -->
            <!-- header area start -->
            <?php include("header.php");
            
            
               function simpleXORDecrypt($encryptedData, $key) {
                $decodedData = base64_decode($encryptedData); // Decode Base64
                $decrypted = "";
                
                for ($i = 0; $i < strlen($decodedData); $i++) {
                    $decrypted .= chr(ord($decodedData[$i]) ^ ord($key[$i % strlen($key)]));
                }
                
                return $decrypted;
            }


            if (isset($_POST['price'])) {
                $encryptedPrice = $_POST['price']; // Get the encrypted price from form
                $secretKey = "mySecretKey"; // Same key as in JavaScript
            
                $decryptedPrice = simpleXORDecrypt($encryptedPrice, $secretKey);
                // echo "Decrypted Price: " . htmlspecialchars($decryptedPrice);
            }
            
            
            
            
            
            ?>
            <!-- header area end -->


            <!-- header area end -->

            <!-- Breadcrumb area start -->
            <!-- rts breadcrumb area start -->
            <div class="rts-breadcrumb-area service jarallax">
                <div class="container">
                    <div class="breadcrumb-area-wrapper">
                        <h1 class="title">Checkout</h1>
                        <div class="nav-bread-crumb">
                            <a href="index.html">Home</a>
                            <a href="#" class="current">Checkout</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- rts breadcrumb area end -->
            <!-- Breadcrumb area end -->
            <main class="ms-main rts-section-gap">
                <div class="ms-page-content">

                    <!--================= Checkout Area Start =================-->
                    <article id="post-284" class="page checkout-area type-page status-publish hentry">
                        <div class="ms-sp--header container">
                            <h2 class="title">Checkout</h2>
                        </div>
                        <div class="ms-default-page container entry-content">
                            <div class="woocommerce">
                             
                                <div class="woocommerce-notices-wrapper"></div>
                               
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="full-grid">
                                                <form method="post" id="forms">
                                                <div class="billing-fields">
                                                    <div class="checkout-title">
                                                        <h3>Billing details</h3>
                                                    </div>
                                                    <div class="form-content-box">
                                                        <div class="row">
                                                            <div class="col-md-6 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label>Name *</label>
                                                                    <input id="name" name="name" class="form-control-mod" type="text" required="">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label>VIN / HIN Number *</label>
                                                                    <input id="vin" name="vin" class="form-control-mod number" type="text" required="">
                                                                </div>
                                                            </div>
                                                        </div>  

                                                        <div class="row">
                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label>Phone *</label>
                                                                    <input id="phone" name="phone" class="form-control-mod" type="text" required="">
                                                                </div>
                                                            </div>
                                                       
                                                        <div class="col-md-6 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label>Email Address *</label>
                                                                    <input id="email" name="email" class="form-control-mod" type="email" required="">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div><!-- .billing-fields -->
                                                <div class="additional-fields">
                                                    <div class="form-content-box">
                                                        <div class="checkout-title">
                                                            <h3>Additional information</h3>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                                <div class="form-group">
                                                                    <label>Order notes (optional)</label>
                                                                    <textarea placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                        </form>
                                           
                                            </div>
                                        </div>
                                        <div class="pl-lg-5 col-md-4">
                                            <h3 id="order_review_heading">Your order</h3>
                                            <div id="order_review" class="woocommerce-checkout-review-order">
                                                <table class="ms-checkout-review-order-table shop_table woocommerce-checkout-review-order-table">
                                                    <tbody>
                                                        <tr class="cart_item">
                                                            <td colspan="2">
                                                                <div class="ms-checkout-product">
                                                                   
                                                                    <div class="ms-checkout-product__content">
                                                                        <h5><?php if (isset($_POST['plan'])) {
                                                                        echo $_POST['plan']; 
                                                                }
                                                                       ?>  <span class="product-quantity">× 1</span>
                                                                        </h5>
                                                                        <span class="woocommerce-Price-amount amount"><bdi><span
                                                                                    class="woocommerce-Price-currencySymbol"></span><?php if (isset($_POST['price'])) {
                                                                        echo  $decryptedPrice; 
                                                                }
                                                                       ?>  </bdi></span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                      
                                                    </tbody>
                                                    <tfoot>
                                                        <tr class="cart-subtotal">
                                                            <th>Subtotal</th>
                                                            <td>
                                                                <span class="woocommerce-Price-amount amount">
                                                                    <bdi><span class="woocommerce-Price-currencySymbol"></span><?php if (isset($_POST['price'])) {
                                                                        echo  $decryptedPrice; 
                                                                }
                                                                       ?></bdi>
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr class="order-total">
                                                            <th>Total</th>
                                                            <td>
                                                                <strong>
                                                                    <span class="woocommerce-Price-amount amount">
                                                                        <bdi><span class="woocommerce-Price-currencySymbol"></span><?php if (isset($_POST['price'])) {
                                                                        echo  $decryptedPrice; 
                                                                }
                                                                       ?></bdi>
                                                                    </span>
                                                                </strong>
                                                            </td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                                <div id="payment" class="woocommerce-checkout-payment">
                                                 
                                                    <div class="form-row place-order">
                                                       
                                                        <div class="woocommerce-terms-and-conditions-wrapper">
                                                            <div class="woocommerce-privacy-policy-text">
                                                                <p>Your personal data will be used to process your order,
                                                                    support your experience throughout this website, and for
                                                                    other purposes described in our
                                                                    <!-- <a class="woocommerce-privacy-policy-link" >privacy policy</a>. -->
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="ms-proceed-to-checkout wc-proceed-to-checkout">
                                                            <!-- <a href="#" id="checkout-button" class="rts-btn btn-primary button"> Place Order</a> -->
                                                             <form id="payment-form"> 
                                                             <div id="paypal-button-container"></div>               
                                                                                                       
                                                           
                                                             <input type="hidden" id="amount" value="<?php if (isset($_POST['price'])) {
                                                                        echo  $decryptedPrice; 
                                                                }
                                                                       ?>"> 
                                                                       <input type="hidden" id="currency" value="<?php if (isset($_POST['code'])) {
                                                                        echo $_POST['code']; 
                                                                }
                                                                       ?>"> 
                                                           
                                                            <!-- <button type="submit" class="rts-btn btn-primary button">Pay with Stripe</button> -->
                                                            </form>
                                                            <div id="card-errors" class="text-danger mt-2"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                
                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </article>
                    <!--================= Checkout Area End =================-->
                </div>
            </main>
        </div>
    </div>

    <?php include("footer.php");?>
   
    <script>

 
document.addEventListener("DOMContentLoaded", function () {
    var amount = <?php echo isset($decryptedPrice) ? $decryptedPrice : 0; ?>;
    let currency = document.getElementById("currency").value; // Get currency

    paypal.Buttons({
        createOrder: function(data, actions) {
              let name = document.querySelector("input[name='name']").value;
        let vin = document.querySelector("input[name='vin']").value;
        let phone = document.querySelector("input[name='phone']").value;
        let email = document.querySelector("input[name='email']").value;

        if (!name || !vin || !phone || !email) {
    alert("⚠️ Please fill in all the fields before proceeding.");
    return actions.reject(); // ✅ This stops execution
}


        // Store form data for later submission
        sessionStorage.setItem("formData", JSON.stringify({ name, vin, phone, email }));




            return actions.order.create({
                purchase_units: [{
                    amount: {
                        value: amount,  // Amount in selected currency
                        currency_code: currency
                    }
                }],
                 application_context: {
                shipping_preference: "NO_SHIPPING"
            }
            });
        },
        // onApprove: function(data, actions) {
        //     return actions.order.capture().then(function(details) {
        //         console.log("✅ Payment Approved:", details);
        //         sendPaymentToServer(details);
        //     });
        // },
        onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            console.log("✅ Payment Approved:", details);

            // Collect form data
            let formData = JSON.parse(sessionStorage.getItem("formData"));
            // Merge PayPal details with form data
            let paymentData = {
                id: details.id,
                name: formData.name,
                vin: formData.vin,
                phone: formData.phone,
                email: formData.email,
                amount: details.purchase_units[0].amount.value,
                currency: details.purchase_units[0].amount.currency_code
            };
            sendPaymentToServer(paymentData);

        });
    },
        onError: function(err) {
            console.error("❌ PayPal Error:", err);
            alert("Payment failed. Please try again.");
        }
    }).render("#paypal-button-container");
    
function sendPaymentToServer(paymentDetails) {
    fetch("process_paypal.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(paymentDetails),
    })
    .then(response => response.text()) // Read as text first
    .then(text => {
        console.log("📩 Raw Response:", text); // Debug full response
        return text ? JSON.parse(text) : {}; // Parse only if there's data
    })
    .then(data => {
        alert(data.success 
            ? "✅ Payment Successful!" 
            : "❌ Payment Failed: " + (data.error || "Unknown Error"));
    })
    .catch(error => {
        alert("❌ Payment processing error.");
        console.error("❌ Fetch Error:", error);
    });
}
    // function sendPaymentToServer(paymentDetails) {
    //     fetch("process_paypal.php", {
    //         method: "POST",
    //         headers: { "Content-Type": "application/json" },
    //         body: JSON.stringify(paymentDetails),
    //     })
    //     .then(response => response.json())
    //     .then(data => {
    //         if (data.success) {
    //             alert("✅ Payment Successful!");
    //         } else {
    //             alert("❌ Payment Failed: " + data.error);
    //         }
    //     })
    //     .catch(error => console.error("Error:", error));
    // }
});



</script>
        </body>
</html>