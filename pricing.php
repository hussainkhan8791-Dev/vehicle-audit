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
                        <h1 class="title">Pricing</h1>
                        <div class="nav-bread-crumb">
                            <a href="/">Home</a>
                            <a href="#" class="current">Pricing</a>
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
                            <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Pricing</p>
                            <h2 class="section-title wow move-right">Transparent Pricing for Your<span> Car</span></h2>
                        </div>
                       
                    </div>
                    <div class="row g-5 align-items-center mt--40">
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Silver</p>
                                  <div class="price silver-price" >$55</div>
                                  
                                   
                                </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Market Value
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Vehicle Specifications
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                </ul>
                                
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="silverprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="silver">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper mid">
                                <div class="pricing-top">
                                    <p class="sub-title">Gold</p>
                                    <div class="price gold-price" >$79</div>
                                  
                                   
                                </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        HQ Car Images
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Market Value
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>                                     
                                </ul>
                                <!-- <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->



                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="goldprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="gold">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Platinum </p>
                                   <div class="price platinum-price">$110</div>
                                   
                                </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        2 Buyers Numbers from our Directory
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Buy one get another Report Free for Lifetime
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         HQ Car Images

                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                </ul>
                                <!-- <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="platinumprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="platinum">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <section class="rts-pricing-area mt--80">
                <div class="container">
                    <div class="section-top">
                        <div class="section-title-area2">
                            <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Pricing</p>
                            <h2 class="section-title wow move-right">Transparent Pricing for Your<span> Bike</span></h2>
                        </div>
                       
                    </div>
                    <div class="row g-5 align-items-center mt--40">
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Silver</p>
                                  <div class="price silver-price" >$55</div>
                                   
                                </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Market Value
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Vehicle Specifications
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                </ul>
                                <!-- <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="silverprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="silver">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper mid">
                                <div class="pricing-top">
                                    <p class="sub-title">Gold</p>
                                    <div class="price gold-price" >$79</div>
                                  
                                </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        HQ Car Images
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Market Value
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                </ul>
                                <!-- <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="goldprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="gold">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Platinum </p>
                                   <div class="price platinum-price">$110</div>
                                   
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        2 Buyers Numbers from our Directory
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Buy one get another Report Free for Lifetime
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         HQ Car Images

                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                 </ul> 
                                 
                                 <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="platinumprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="platinum">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
</div>  
                        </div>
                    </div>
                </div>
            </section>



            <section class="rts-pricing-area mt--80">
                <div class="container">
                    <div class="section-top">
                        <div class="section-title-area2">
                            <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Pricing</p>
                            <h2 class="section-title wow move-right">Transparent Pricing for Your<span> Boat</span></h2>
                        </div>
                       
                    </div>
                    <div class="row g-5 align-items-center mt--40">
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Silver</p>
                                    <div class="price" id="silver-price">$100</div>
                                  
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Market Value
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Vehicle Specifications
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                </ul> 
                                  
                                  <!--  <div class=" pricing-topp pricing-top  mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Chooses Plan</a>
                                </div> -->
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="silverpriceb" value="" name="price">
                                    <input  type="hidden" name="plan" value="silver">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
</div>  
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper mid">
                                <div class="pricing-top">
                                    <p class="sub-title">Gold</p>
                                    <div class="price" id="gold-price">$155</div>
                                  
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        HQ Car Images
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Market Value
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                 </ul> 
                                 
                                 <!-- <div class=" pricing-topp pricing-top  mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Chooses Plan</a>
                                </div> -->
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="goldpriceb" value="" name="price">
                                    <input  type="hidden" name="plan" value="gold">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
</div>  
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Platinum </p>
                                    <div class="price" id="platinum-price">$200 </div>
                                   
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        2 Buyers Numbers from our Directory
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Buy one get another Report Free for Lifetime
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         HQ Car Images

                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                 </ul>
                                 
                                 <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="platinumpriceb" value="" name="price">
                                    <input  type="hidden" name="plan" value="platinum">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
</div>  
                        </div>
                    </div>
                </div>
            </section>



            <section class="rts-pricing-area rts-section-gap">
                <div class="container">
                    <div class="section-top">
                        <div class="section-title-area2">
                            <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Pricing</p>
                            <h2 class="section-title wow move-right">Transparent Pricing for Your<span> RV's</span></h2>
                        </div>
                       
                    </div>
                    <div class="row g-5 align-items-center mt--40">
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Silver</p>
                                  <div class="price silver-price" >$55</div>
                                   
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Market Value
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Vehicle Specifications
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                 <!-- </ul> <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->

                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="silverprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="silver">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
</div>  
                        </div>

                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper mid">
                                <div class="pricing-top">
                                    <p class="sub-title">Gold</p>
                                    <div class="price gold-price" >$79</div>
                                  
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        HQ Car Images
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Vehicle Overview
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Market Value
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                 </ul>
                                  <!-- <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->
                                <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="goldprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="gold">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
</div>  

                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="pricing-wrapper">
                                <div class="pricing-top">
                                    <p class="sub-title">Platinum </p>
                                   <div class="price platinum-price">$110</div>
                                   
                                     </div>
                                <ul class="pricing-list">
                                    <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        2 Buyers Numbers from our Directory
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Buy one get another Report Free for Lifetime
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         HQ Car Images

                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Sales Listing
                                     </li>
                                     <li>
                                        <i class="fa-sharp fa-solid fa-circle-check"></i>
                                        Accident Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Salvage
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Theft Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Title Record
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Impounds
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Exports
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Open Recalls
                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Installed Options and Packages

                                     </li>
                                     <li>
                                         <i class="fa-sharp fa-solid fa-circle-check"></i>
                                         Active/Expire Warranty

                                     </li>
                                 </ul>
                                 <div class="pricing-topp pricing-top mt--20">
                                    <form class="secureForm" method="post" action="checkout.php">
                                    <input type="hidden" class="platinumprice" value="" name="price">
                                    <input  type="hidden" name="plan" value="platinum">
                                    <input  type="hidden" id="code" name="code" value="">
                                <input type="submit" class="rts-btn radius-small btn-border pricing-btn" value="Buy Now">
                                    </form>
                            </div>
                                 <!-- <div class="pricing-topp pricing-top mt--20">
                                    <a href="pricing.html" class="rts-btn radius-small btn-border pricing-btn">Buy Now</a>
                                </div> -->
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
document.addEventListener("DOMContentLoaded", function () {
    const baseCurrency = "USD"; // Default currency

    // Define base prices in USD
    const priceList = {
        "silver-price": 55,
        "gold-price": 79,
        "platinum-price": 110
    };
    const priceListt = {
        "silverprice": 55,
        "goldprice": 79,
        "platinumprice": 110
    };

    const priceListb = {
        "silverpriceb": 100,
        "goldpriceb": 155,
        "platinumpriceb": 200
    };
    const priceListsb = {
        "silver-price": 100,
        "gold-price": 155,
        "platinum-price": 200
    };

    // Currency symbols
    const currencySymbols = {
        "USD": "$", "EUR": "€", "GBP": "£",
        "CAD": "C$", "AUD": "A$", "SEK": "kr",
        "BHD": ".د.ب", "DKK": "kr", "JOD": "د.ا",
        "OMR": "ر.ع", "NZD": "$"
    };

    const exchangeRates = {
        "USD": 1, "EUR": 0.9244, "GBP": 0.7898, "CAD": 1.2762,
        "AUD": 1.2532, "SEK": 10.8050, "BHD": 0.3770, "DKK": 6.8886,
        "JOD": 0.7090, "OMR": 0.3850, "NZD": 1.4018
    };
    function simpleXOREncrypt(data, key) {
    let encrypted = "";
    for (let i = 0; i < data.length; i++) {
        encrypted += String.fromCharCode(data.charCodeAt(i) ^ key.charCodeAt(i % key.length));
    }
    return btoa(encrypted); // Convert to Base64 for safe transport
}

// Example Usage
const secretKey = "mySecretKey";
    // Function to update prices
    function updatePrices(targetCurrency) {
        if (!exchangeRates[targetCurrency]) {
            console.error("Invalid currency code.");
            return;
        }
        const rate = exchangeRates[targetCurrency];
        const symbol = currencySymbols[targetCurrency] || "$";

        // Update car pricing
        Object.keys(priceList).forEach(className => {
            document.querySelectorAll(`.${className}`).forEach(element => {
                let calculatedPrice = (priceList[className] * rate).toFixed(2);
                element.innerText = `${symbol}${calculatedPrice}`;
                // element.setAttribute("data-price", calculatedPrice);
            });
        });

        Object.keys(priceListt).forEach(className => {
            document.querySelectorAll(`.${className}`).forEach(element => {
                let calculatedPrice = (priceListt[className] * rate).toFixed(2);
                let encryptedPrice = simpleXOREncrypt(calculatedPrice, secretKey);
                element.value = encryptedPrice;
                //  element.value = `${symbol}${encodedPrice}`;
               
            });
        });

        // Update boat pricing
        Object.keys(priceListb).forEach(className => {
            document.querySelectorAll(`.${className}`).forEach(element => {
                let calculatedPrice = (priceListb[className] * rate).toFixed(2);
                let encryptedPrice = simpleXOREncrypt(calculatedPrice, secretKey);
                element.value = encryptedPrice;
                // element.setAttribute("data-price", calculatedPrice);
            });
        });

        
        Object.keys(priceListsb).forEach(idName => {
    let element = document.getElementById(idName); // Select by ID
    if (element) {
        let calculatedPrice = (priceListsb[idName] * rate).toFixed(2);
        element.innerText = `${symbol}${calculatedPrice}`;
        // element.setAttribute("data-price", calculatedPrice); // Uncomment if needed
    }
});

        // Update hidden currency field
        document.querySelectorAll("form input[name='code']").forEach(input => {
    input.value = targetCurrency;
});
    }

    // **Fix: Form submission event listener**
    document.querySelectorAll(".secure-form").forEach(form => {
        form.addEventListener("submit", function (event) {
            let wrapper = this.closest(".pricing-wrapper"); // Find the pricing wrapper
            let priceElement = wrapper.querySelector(".silverprice, .goldprice, .platinumprice, .silverpriceb, .goldpriceb, .platinumpriceb");

            let priceInput = this.querySelector("[name='price']");  // Get the hidden input for price

            if (priceElement && priceInput) {
                priceInput.value = priceElement.getAttribute("data-price"); // Set price before submitting
            }
        });
    });

    // Get currency from URL (e.g., ?c=EUR)
    const urlParams = new URLSearchParams(window.location.search);
    const targetCurrency = urlParams.get("c") || "USD"; // Default to USD
    updatePrices(targetCurrency);
});
 
</script>



</body>


</html>