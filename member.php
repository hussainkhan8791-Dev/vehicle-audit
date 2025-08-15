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
</head>

<body class="with-sidebar">
  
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
          

            <?php include("header.php"); ?>
            <!-- header area end -->


            <!-- header area end -->

            <!-- Breadcrumb area start -->
            <!-- rts breadcrumb area start -->
            <div class="rts-breadcrumb-area portfolio-3 jarallax">
                <div class="container">
                    <div class="breadcrumb-area-wrapper">
                        <h1 class="title">Membership    </h1>
                        <div class="nav-bread-crumb">
                            <a href="/">Home</a>
                            <a href="#" class="current">Membership</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- rts breadcrumb area end -->
            <!-- Breadcrumb area end -->
            <!-- Pricing Start -->
            <section class="rts-pricing-area mt--80">
                <div class="container">
                    <div class="section-top">
                        <div class="section-title-area2">
                            <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">PLANS</p>
                            <h2 class="section-title wow move-right">Exclusive<span> Membership</span>  Plans – Get More for Less</h2>
                        </div>
                       
                    </div>
                    <div class="row g-5 align-items-center mt--40 pb--80">
                        <div class="col-lg-3 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Monthly</p>
                                    <div class="price">$90</div>                            
                                </div>
                             
                                <!-- <div class="pricing-topp pricing-top mt--20">
                                <a href="country.php" class="rts-btn radius-small btn-border pricing-btn">Choose Plan</a>
                            </div> -->
                            <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php"  onsubmit="encryptPrice(this)">
                                    <input type="hidden" name="price" id="encryptedPrice">
                                    <input  type="hidden" name="plan" value="Monthly">
                                    <input  type="hidden" id="code" name="code" value="USD">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>

                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <div class="pricing-wrapper mid">
                                <div class="pricing-top">
                                    <p class="sub-title">6 months</p>
                                    <div class="price">$260</div>
                                </div>
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php"  onsubmit="encryptPrice(this)">
                                    <input type="hidden" name="price" id="encryptedPrice">
                                    <input  type="hidden" name="plan" value="6 months">
                                    <input  type="hidden" id="code" name="code" value="USD">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">1 Year </p>
                                    <div class="price">$500 </div>
                                   
                                </div>
                               
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php"  onsubmit="encryptPrice(this)">
                                    <input type="hidden" name="price" id="encryptedPrice">
                                    <input  type="hidden" name="plan" value="1 Year">
                                    <input  type="hidden" id="code" name="code" value="USD">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Life time </p>
                                    <div class="price">$5000 </div>
                                   
                                </div>
                               
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php"  onsubmit="encryptPrice(this)">
                                    <input type="hidden" name="price" id="encryptedPrice">
                                    <input  type="hidden" name="plan" value="Life Time">
                                    <input  type="hidden" id="code" name="code" value="USD">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Pricing End -->
            <!-- Counter Area Start -->
            <section class="rts-counter-area jarallax">
                <div class="container">
                    <div class="counter-inner">
                        <div class="inner wow zoomIn" data-wow-delay=".2s" data-wow-duration="1s">
                            <div class="icon">
                                <img src="assets/images/counter/icon-01.svg" width="74" alt="">
                            </div>
                            <div class="text">
                                <h3 class="title cw"><span class="counter">4</span><span>+</span></h3>
                                <p class="desc">Years of Car Report Industry</p>
                            </div>
                        </div>
                        <div class="inner wow zoomIn" data-wow-delay=".4s" data-wow-duration="1s">
                            <div class="icon">
                                <img src="assets/images/counter/icon-02.svg" alt="">
                            </div>
                            <div class="text">
                                <h3 class="title cw"><span class="counter">2500</span><span>k</span></h3>
                                <p class="desc">user’s Review</p>
                            </div>
                        </div>
                        <div class="inner wow zoomIn" data-wow-delay=".6s" data-wow-duration="1s">
                        <div class="icon" style="width:50px">
                                <img src="assets/images/counter/icon-03.svg" alt="">
                            </div>
                            <div class="text">
                                <h3 class="title cw"><span class="counter">15</span><span>+</span></h3>
                                <p class="desc">Countries Vehicle history data</p>
                            </div>
                        </div>
                        <div class="inner wow zoomIn" data-wow-delay=".8s" data-wow-duration="1s">
                            <div class="icon">
                                <img src="assets/images/counter/icon-04.svg" alt="">
                            </div>
                            <div class="text">
                                <h3 class="title cw"><span class="counter">99</span><span>+</span></h3>
                                <p class="desc">Auto Data Inspection customers</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Counter Area End -->
            <!-- Brand Area Start -->
            <section class="rts-brand-area rts-section-gapTop pb--100">
                <div class="container">
                    <div class="section-title-area2">
                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration="1s">Partners</p>
                        <h2 class="section-title wow move-right">Browse by <span>Company</span></h2>
                    </div>
                    <div class="section-inner mt--80">
                        <ul>
                            <li class="wow fadeInUp" data-wow-delay=".2s" data-wow-duration="1s"><img src="assets/images/brand/01.svg" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay=".4s" data-wow-duration="1s"><img src="assets/images/brand/02.svg" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay=".6s" data-wow-duration="1s"><img src="assets/images/brand/03.svg" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay=".8s" data-wow-duration="1s"><img src="assets/images/brand/04.svg" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay="1s" data-wow-duration="1s"><img src="assets/images/brand/05.png" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay="1.2s" data-wow-duration="1s"><img src="assets/images/brand/06.png" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay="1.4s" data-wow-duration="1s"><img src="assets/images/brand/07.png" alt=""></li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- Brand Area End -->
          
        </div>
    </div>

   
    <?php include("footer.php");?>

    <script>
function simpleXOREncrypt(data, key) {
    let encrypted = "";
    for (let i = 0; i < data.length; i++) {
        encrypted += String.fromCharCode(data.charCodeAt(i) ^ key.charCodeAt(i % key.length));
    }
    return btoa(encrypted); // Convert to Base64 for safe transport
}

// Secret key (should be the same as in PHP)
const secretKey = "mySecretKey";  

function encryptPrice(form) {
    let priceMap = {
        "Monthly": "10",
        "6 months": "260",
        "1 Year": "500",
        "Life Time": "5000"
    };

    let plan = form.querySelector("input[name='plan']").value;
    let price = priceMap[plan]; // Get price dynamically based on the plan

    let encryptedPrice = simpleXOREncrypt(price, secretKey);
    form.querySelector("#encryptedPrice").value = encryptedPrice; // Store encrypted price
}
</script>
</body>
</html>