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
    <style>
        input[type="number"]::-webkit-inner-spin-button,
input[type="number"]::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

/* Hide arrows for Firefox */
input[type="number"] {
    -moz-appearance: textfield;
    border: navajowhite;
    background-color: #fbfbfb;
}
    </style>
</head>

<body>
    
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
         

		<?php include("header.php"); ?>
            <!-- Banner area start -->
            <!-- <section class="rts-banner-area-three">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-7">
                            <div class="section-title-area">
                                <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Drive Smart, Buy Secure – Trusted Vehicle History Reports</p>
                                <h1 class="section-title wow move-right">Your Journey Starts Here: Find Your  
                                    <span>Vehicle </span>Report
                                </h1>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <p class="right-desc">
                            Experience the Future of Driving with Epicvincheck. Explore a Selection Designed to Enhance Your Journey with Confidence and Innovation.
                            </p>
                        </div>
                        <div class="col-lg-7">
                            <div class="select-inner">
                                <div class="select-area-down wow fadeInUp" data-wow-delay=".8s" data-wow-duration="1s">
                                <div class="select-2" >
                                    <form  action="country.php" method="post" style=" display: flex; justify-content: space-between;">
                                      
                                    
                                    <input type="number" name="vin" style=" width:50%" require >
                                   
                                    
                                    
                                    <button type="submit" class="rts-btn radius-small icon btn-primary">                                      
                                        Get Report
                                    </button>
                                    </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="banner-hero">
                    <img class="wow slideInRight" data-wow-delay=".5s" data-wow-duration="2s" src="assets/images/feature/slider-01.webp" width="1555" alt="">
                </div>
            </section> -->
            <!-- Banner area end -->

            <section class="rts-banner-area video-banner ptb--80  mb--80">
                <div class="rts-hero__video">
                    <video loop="" muted="" autoplay="" src="assets/images/portfolio/33.mp4" class="appl1-hdvd-xx"></video>
                </div>
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="banner-area-one bg_image position-relative">
                                <div class="banner-content-area">
                                    <div class="pre-title wow fadeInUp" data-wow-delay=".2s" data-wow-duration="1s">
                                        <span>Shop With Confidence – Quality Vehicles</span>
                                    </div>
                                    <h1 class="title wow fadeInUp" data-wow-delay=".4s" data-wow-duration="1s">Your Journey Starts Here: Find Your  
                                    <span>Vehicle </span>Report</h1>
                                 
                                       
                                      
                                     
                                     
                                     <a href="country.php"  class="rts-btn btn-primary radius-small icon" style="margin:auto; border-radius:50px!important; padding:15px 80px; gap:20px;">
                                                       Get Report
                                                        <svg width="19" height="14" viewBox="0 0 19 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M13.1528 6.00811L15.1813 5.18842C15.3309 5.10019 15.4978 5.04519 15.6706 5.02715C15.8434 5.00911 16.018 5.02844 16.1827 5.08385C16.3473 5.13926 16.4981 5.22943 16.6249 5.34826C16.7516 5.46709 16.8513 5.61179 16.9172 5.77255C16.9502 5.8559 17.0149 5.92278 17.0971 5.95859C17.1793 5.9944 17.2723 5.99621 17.3558 5.96363C17.4394 5.93106 17.5066 5.86674 17.5429 5.78474C17.5791 5.70274 17.5815 5.60972 17.5494 5.52601C17.3736 5.0788 17.0318 4.71681 16.5954 4.51566C16.159 4.31452 15.6617 4.28978 15.2075 4.44661L13.9709 1.86671C13.7783 1.50841 13.4892 1.21119 13.1364 1.00872C12.7836 0.806256 12.3811 0.706623 11.9746 0.72111H5.69838C5.29189 0.706618 4.88947 0.806252 4.5367 1.00872C4.18393 1.2112 3.89492 1.50842 3.70239 1.86671L2.46493 4.44766C2.18546 4.35271 1.88745 4.32546 1.5954 4.36816C1.30335 4.41085 1.02561 4.52228 0.785021 4.69326C0.544436 4.86424 0.347882 5.0899 0.211526 5.35167C0.0751708 5.61344 0.00291053 5.90384 0.00068986 6.19899C0.00224379 6.41916 -0.00051108 7.49933 0.000669637 7.74197V10.4673C0.000691269 10.6313 0.0634892 10.7891 0.176179 10.9083C0.288869 11.0275 0.442906 11.0991 0.606686 11.1083V12.2894C0.606965 12.5403 0.706713 12.7807 0.884052 12.9581C1.06139 13.1355 1.30184 13.2353 1.55266 13.2356H2.76668C3.01755 13.2353 3.25807 13.1356 3.43548 12.9582C3.61289 12.7808 3.71269 12.5403 3.71298 12.2894V11.1119H11.1124C11.2012 11.1101 11.2858 11.0735 11.3479 11.0101C11.41 10.9466 11.4448 10.8614 11.4448 10.7726C11.4448 10.6838 11.41 10.5985 11.3479 10.5351C11.2858 10.4717 11.2012 10.4351 11.1124 10.4333H5.53436C5.51034 10.2485 5.59193 10.0507 5.80241 10.0499H11.0104C11.0992 10.0481 11.1837 10.0116 11.2458 9.94815C11.308 9.88472 11.3428 9.79946 11.3428 9.71066C11.3428 9.62186 11.308 9.5366 11.2458 9.47317C11.1837 9.40974 11.0992 9.37319 11.0104 9.37137H5.80241C5.66848 9.37269 5.5363 9.40198 5.41435 9.45736C5.2924 9.51274 5.18337 9.59299 5.09424 9.69297C5.00511 9.79295 4.93786 9.91045 4.8968 10.0379C4.85573 10.1654 4.84176 10.3001 4.85577 10.4333C3.81305 10.4355 1.73428 10.4317 0.679253 10.4333V8.07632H2.76669C2.83334 8.07534 2.89825 8.05486 2.9534 8.01741C3.00855 7.97997 3.05153 7.9272 3.07704 7.86561C3.10255 7.80402 3.10947 7.73631 3.09694 7.67083C3.08442 7.60536 3.053 7.54499 3.00656 7.49716C2.49017 7.01359 1.85698 6.12142 1.05003 6.18392L0.681024 6.1839C0.684878 6.00118 0.730963 5.82183 0.81567 5.65989C0.900378 5.49794 1.02141 5.3578 1.1693 5.25042C1.31718 5.14304 1.48791 5.07134 1.66813 5.04092C1.84834 5.01051 2.03314 5.02221 2.20808 5.07511C3.0697 5.37141 4.8627 6.31875 5.78551 6.25667L11.8894 6.25664C12.3228 6.25738 12.752 6.17294 13.1528 6.00811ZM1.28528 11.1119H3.03442V12.2894C3.03435 12.3604 3.00612 12.4285 2.95592 12.4786C2.90573 12.5288 2.83767 12.557 2.7667 12.557H1.55267C1.48175 12.5569 1.41377 12.5287 1.36364 12.4785C1.31351 12.4284 1.28533 12.3604 1.28528 12.2894V11.1119ZM1.66864 7.11859L1.94763 7.39774H0.679263V6.86246C1.01671 6.8517 1.42423 6.84327 1.66864 7.11859ZM4.7756 5.37889L3.09538 4.70172L4.31438 2.15979C4.45333 1.91849 4.65589 1.72 4.89995 1.58596C5.14401 1.45192 5.4202 1.3875 5.69838 1.39971H11.9746C12.2529 1.38757 12.5291 1.45205 12.7733 1.5861C13.0174 1.72016 13.2201 1.91865 13.3592 2.15996L14.5773 4.70114L12.897 5.37974C12.5774 5.51116 12.235 5.57854 11.8894 5.57805H5.78552C5.43902 5.57912 5.09575 5.51143 4.7756 5.37889Z" fill="white"></path>
                                                            <path d="M6.80079 7.39746C6.71201 7.39928 6.62748 7.43583 6.56533 7.49926C6.50319 7.56269 6.46838 7.64795 6.46838 7.73675C6.46838 7.82555 6.50319 7.91081 6.56533 7.97424C6.62748 8.03767 6.71201 8.07421 6.80079 8.07603H10.8723C10.9611 8.07421 11.0456 8.03767 11.1077 7.97424C11.1699 7.91081 11.2047 7.82555 11.2047 7.73675C11.2047 7.64795 11.1699 7.56269 11.1077 7.49926C11.0456 7.43583 10.9611 7.39928 10.8723 7.39746H6.80079Z" fill="white"></path>
                                                            <path d="M17.0355 9.4717H15.8526V8.28899C15.8526 8.19901 15.8169 8.11271 15.7532 8.04908C15.6896 7.98545 15.6033 7.94971 15.5133 7.94971C15.4233 7.94971 15.337 7.98545 15.2734 8.04908C15.2098 8.11271 15.174 8.19901 15.174 8.28899V9.4717H13.9911C13.9012 9.4717 13.8149 9.50745 13.7512 9.57108C13.6876 9.63471 13.6519 9.72101 13.6519 9.81099C13.6519 9.90098 13.6876 9.98727 13.7512 10.0509C13.8149 10.1145 13.9012 10.1503 13.9911 10.1503H15.174V11.3332C15.174 11.4231 15.2098 11.5094 15.2734 11.5731C15.337 11.6367 15.4233 11.6724 15.5133 11.6724C15.6033 11.6724 15.6896 11.6367 15.7532 11.5731C15.8168 11.5094 15.8526 11.4231 15.8526 11.3332V10.1503H17.0355C17.1243 10.1486 17.2089 10.112 17.2712 10.0486C17.3334 9.98516 17.3682 9.89985 17.3682 9.811C17.3682 9.72214 17.3334 9.63683 17.2712 9.57339C17.2089 9.50994 17.1243 9.47344 17.0355 9.4717Z" fill="white"></path>
                                                            <path d="M15.5133 6.32373C14.5889 6.32478 13.7027 6.69244 13.0491 7.34605C12.3954 7.99967 12.0277 8.88587 12.0266 9.81024C12.2182 14.4358 18.8091 14.4344 19 9.8102C18.9989 8.88583 18.6312 7.99965 17.9775 7.34604C17.3239 6.69243 16.4377 6.32478 15.5133 6.32373ZM15.5133 12.6183C14.7688 12.6175 14.0551 12.3213 13.5286 11.7949C13.0022 11.2685 12.7061 10.5547 12.7052 9.81024C12.8463 6.09026 18.1808 6.09128 18.3214 9.81026C18.3205 10.5547 18.0244 11.2685 17.498 11.7949C16.9715 12.3214 16.2578 12.6175 15.5133 12.6183Z" fill="white"></path>
                                                        </svg>
                                                    </a>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>





            <!-- Portfolio Area Start -->
        
            <!-- Portfolio Area End -->

            <!-- About Area Start -->
            <section class="rts-about-area-three">
                <div class="left-image jarallax jara-mask-1">
                    <img src="assets/images/about/06.webp" width="678" class="jarallax-img" alt="">
                </div>
                <div class="container">
                    <div class="section-inner">
                        <div class="row align-items-center justify-content-end">
                            <div class="col-lg-8">
                                <div class="about-content-area">
                                    <div class="section-title-area">
                                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">About
                                            Us</p>
                                        <h2 class="section-title wow move-right">
                                        Fuel Your Passion: Get Exclusive <span>Vehicle History Reports</span> and Expert Insights for Smarter Buying
                                            
                                        </h2>
                                    </div>
                                    <div class="bottom-content d-flex">
                                        <div class="image-area jarallax jara-mask-1">
                                            <img class="jarallax-img" src="assets/images/about/07.jpeg" width="318" alt="">
                                        </div>
                                        <div class="text">
                                            <p class="desc">Welcome to Epicvincheck – Where Transparency Drives Every Purchase. Get Detailed Vehicle History Reports to Make Informed Decisions.
                                            </p>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- About Area End -->













			<section class="rts-service-area bg-heading rts-section-gap mt--150">
                <div class="container">
                    <div class="section-title-area2">
                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration="1s">Our Service</p>
                        <h2 class="section-title cw wow move-right">We Know Your<span> Vehicle’s History</span></h2>
                    </div>
                    <div class="section-inner mt--80" style="margin-left:50px; margin: right 50px;">
                        <div class="service-wrapper-2">
                            
                            <div class="content">
                                <h5 class="number">Fuel Efficiency
                                </h5>
                                <p class="desc">Factors such as mileage, vehicle condition, additional features, and real-time market trends contribute to accurately assessing a vehicle's efficiency and overall worth.

</p>
                            </div>
                            <div class="image-area">
                                <a href="#">
                                    <img src="assets/images/service/01.jpg" width="396" alt="">
                                </a>
                            </div>
                           
                        </div>
                        <div class="service-wrapper-2">
                            <div class="content">
                            <h5 class="number">Market Value</h5>
                                <p class="desc">The market value of a vehicle depends on several factors, including demand, supply, condition, age, and mileage. Brand reputation and market trends also play a role. Researching and comparing prices can help buyers determine a fair market value before making a purchase.</p>
                            </div>
                            <div class="image-area">
                                <a href="#">
                                    <img src="assets/images/service/02.jpg" width="396" alt="">
                                </a>
                            </div>
                           
                        </div>
                        <div class="service-wrapper-2">
                            <div class="content">
                                <h5 class="number">Sale History</h5>
                                <p class="desc">A vehicle's sale history is valuable for buyers, dealerships, and manufacturers. It provides insights into previous ownership, usage, accidents, repossessions, and theft cases. This transparency helps consumers make informed purchasing decisions with confidence..</p>
                            </div>
                            <div class="image-area">
                                <a href="#">
                                    <img src="assets/images/service/03.jpg" width="396" alt="">
                                </a>
                            </div>
                           
                        </div>
						<div class="service-wrapper-2">
                            <div class="content">
                                <h5 class="number">Vehicle Inspections
                                </h5>
                                <p class="desc">AutoDataInspection provides detailed vehicle insights, including engine type, year of manufacture, model, and part compatibility. It is a trusted tool for thorough vehicle inspections, ensuring buyers receive accurate information before making a purchase.

.</p>
                            </div>
                            <div class="image-area">
                                <a href="#">
                                    <img src="assets/images/service/service-05.webp" width="396" alt="">
                                </a>
                            </div>
                           
                        </div>

                        <div class="service-wrapper-2">
                           
                            <div class="content">
                                <h5 class="number">Information Theft

                                </h5>
                                <p class="desc">Accessing international vehicle records may require contacting government authorities or utilizing specialized databases and services to verify vehicle legitimacy..</p>
                            </div>
                            <div class="image-area">
                                <a href="#">
                                    <img src="assets/images/service/04.jpg" width="396" alt="">
                                </a>
                            </div>
                           
                        </div>
                        <div class="service-wrapper-2">
                           
                            <div class="content">
                                <h5 class="number">Damages
                                </h5>
                                <p class="desc">Vehicle damage history includes collision records, covering rare accident types and their causes. This information helps buyers understand a vehicle’s past and assess its overall condition before purchasing..</p>
                            </div>
                            <div class="image-area">
                                <a href="#">
                                    <img src="assets/images/service/05.jpg" width="396" alt="">
                                </a>
                            </div>
                           
                        </div>
                    



                    </div>
                  
                </div>
            </section>
		

			<section class="rts-brand-area pt--180">
                <div class="container">
                    <div class="section-title-area2">
                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration="1s">Regions</p>
                        <h2 class="section-title wow move-right">Our  <span>Global</span> Reach</h2>
                    </div>

					<div class="rts-cta-area mt--40">
                <div class="container">
                    <div class="section-inner">
                        <div class="row g-5">
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area jara-mask-1">
                                        <img src="assets/images/flage/uk.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">United Kingdom</h6>
                                    </div>
                                </div>
                            </div>
							<div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/nl.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">New Zealand</h6>
                                    </div>
                                </div>
                            </div>
							<div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/us.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">United States</h6>
                                    </div>
                                </div>
                            </div>							
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/canda.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Canada </h6>
                                    </div>
                                </div>
                            </div>
							<div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/pris.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Netherlands </h6>
                                    </div>
                                </div>
                            </div>							
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/swd.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Sweden </h6>
                                    </div>
                                </div>
                            </div>
							<div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/fan.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">France </h6>
                                    </div>
                                </div>
                            </div>							
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/il.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Ireland </h6>
                                    </div>
                                </div>
                            </div>
							<div class="col-lg-3 col-md-6 col-xs-1 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/prt.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Portugal</h6>
                                    </div>
                                </div>
                            </div>							
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/itl.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Italy </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/aus.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Australia  </h6>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/ger.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Germany  </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/denmark-flag.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Denmark  </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/oman.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Oman   </h6>
                                    </div>
                                </div>
                            </div>  <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/bahrain.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Bahrain   </h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-xs-1">
                                <div class="cta-wrapper">
                                    <div class="image-area  jara-mask-1">
                                        <img src="assets/images/flage/jordan.jpg" class="jarallax-img" alt="">
                                    </div>
                                    <div class="content">
                                       
                                        <h6 class="title cw">Jordan    </h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                </div>
            </section>

            <section class="rts-portfolio-area area-4 rts-section-gap">
                <div class="container">
                    <div class="section-top d-flex justify-content-between align-items-end">
                        <div class="section-title-area">
                            <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Fair Prices</p>
                            <h2 class="section-title wow move-right">Vehicle History at the Right <span>Price</span></h2>

                        </div>
                        <div class="tab-area">
                            <ul class="nav nav-tabs" id="myTab2" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" id="bmw-tab" data-bs-toggle="tab" data-bs-target="#bmw" type="button" role="tab" aria-controls="bmw" aria-selected="true"><img src="assets/images/brand/04.svg" alt="">Car</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="mazda-tab" data-bs-toggle="tab" data-bs-target="#mazda" type="button" role="tab" aria-controls="mazda" aria-selected="false"><img src="assets/images/brand/03.svg" alt="">Bike</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="honda-tab" data-bs-toggle="tab" data-bs-target="#honda" type="button" role="tab" aria-controls="honda" aria-selected="false"><img src="assets/images/brand/05.svg" alt="">Boat</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" id="nissan-tab" data-bs-toggle="tab" data-bs-target="#nissan" type="button" role="tab" aria-controls="nissan" aria-selected="false"><img src="assets/images/brand/07.svg" alt="">Rv's</button>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="section-inner mt--80 wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                <div class="container">
                    <div class=" tab-content" id="myTabContent2">
                        <div class="tab-pane fade show active" id="bmw" role="tabpanel" aria-labelledby="bmw-tab">
                            <div class="slider-area">
                                <div class="swiper projectSlider2">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/04.webp" alt=""></a>
                                                    <!--  -- <span class="tag">New</span> -- -->
                                                   
                                                    <a href="assets/images/portfolio/04.webp" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Silver</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$55</p> 
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/05.webp" alt=""></a>
                                                    <!--  -- <span class="tag">New</span> -- -->
                                                   
                                                    <a href="assets/images/portfolio/05.webp" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Gold</a>
                                                    </h4>
                                                    <ul class="feature-area" style="over">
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
                                                    <div class="button-area">
                                                    <p class="">$79 </p> 
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/06.webp" alt=""></a>
                                                    <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/06.webp" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Platinum</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                    <p class="">$110</p> 
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                     
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="mazda" role="tabpanel" aria-labelledby="mazda-tab">
                            <div class="slider-area">
                                <div class="swiper projectSlider2">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/09.jpg" alt=""></a>
                                                    <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/09.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                       1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Silver</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$55</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/08.jpg" alt=""></a>
                                                     <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/08.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                       1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Gold</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                    <p class="">$79 </p> 
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/07.jpg" alt=""></a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Platinum</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$110</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                        
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="honda" role="tabpanel" aria-labelledby="honda-tab">
                            <div class="slider-area">
                            <div class="swiper projectSlider2">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/06.jpg" alt=""></a>
                                                     <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/06.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Silver</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$100</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/04.jpg" alt=""></a>
                                                    <!--  -- <span class="tag">New</span> -- -->
                                                   
                                                    <a href="assets/images/portfolio/04.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Gold</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$155</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/05.jpg" alt=""></a>
                                                    <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/05.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Platinum</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$200</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                                                         
                                        
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="nissan" role="tabpanel" aria-labelledby="nissan-tab">
                            <div class="slider-area">
                            <div class="swiper projectSlider2">
                                    <div class="swiper-wrapper">
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/11.jpg" alt=""></a>
                                                     <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/11.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Silver</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$55</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/10.jpg" alt=""></a>
                                                    <!--  -- <span class="tag">New</span> -- -->
                                                   
                                                    <a href="assets/images/portfolio/10.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                        1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Gold</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$79</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="swiper-slide">
                                            <div class="project-wrapper2">
                                                <div class="image-area">
                                                    <a href="country.php"><img src="assets/images/portfolio/12.jpg" alt=""></a>
                                                    <!-- <span class="tag">New</span> -->
                                                   
                                                    <a href="assets/images/portfolio/12.jpg" class="gallery-image">
                                                        <img src="assets/images/icon/image.svg" alt="">
                                                       1
                                                    </a>
                                                </div>
                                             
                                                <div class="content-area">
                                                    <h4 class="title "><a href="country.php">Platinum</a>
                                                    </h4>
                                                    <ul class="feature-area">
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
                                                    <div class="button-area">
                                                        <p class="">$110</p>
                                                        <a href="country.php" class="rts-btn btn-primary radius-small">Buy Now</a>


                                                            
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                      
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="swiper-pagination-2"></div>
                    </div>

                </div></div>
            </section>

            <section class="rts-feature-area rts-section-gap">
                <div class="container">
                    <div class="section-title-area2">
                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Featured Car</p>
                        <h2 class="section-title wow move-right">Our Featured <span>Car</span></h2>
                    </div>
                    <div class="slider-area mt--80 wow fadeInUp" data-wow-delay=".3s" data-wow-duration="1s">
                        <div class="swiper featureSlider">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="feature-wrapper">
                                        <div class="image-area">
                                            <img src="assets/images/feature/slider-01.webp" width="961" alt="">
                                        </div>
                                    
                                        <img src="assets/images/feature/round-shape.svg" alt="" class="shape">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="feature-wrapper">
                                        <div class="image-area">
                                            <img src="assets/images/feature/slider-02.webp" width="961" alt="">
                                        </div>
                                     
                                        <img src="assets/images/feature/round-shape.svg" alt="" class="shape">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="feature-wrapper">
                                        <div class="image-area">
                                            <img src="assets/images/feature/slider-03.webp" width="961" alt="">
                                        </div>
                                    
                                        <img src="assets/images/feature/round-shape.svg" alt="" class="shape">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="feature-wrapper">
                                        <div class="image-area">
                                            <img src="assets/images/feature/slider-04.webp" width="961" alt="">
                                        </div>
                                     
                                        <img src="assets/images/feature/round-shape.svg" alt="" class="shape">
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="feature-wrapper">
                                        <div class="image-area">
                                            <img src="assets/images/feature/slider-05.webp" width="961" alt="">
                                        </div>
                                      
                                        <img src="assets/images/feature/round-shape.svg" alt="" class="shape">
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-pagination-3"></div>
                        </div>
                    </div>
                </div>
            </section>


            <!-- Brand Area Start -->
            <section class="rts-brand-area area-2 rts-section-gap mt--120">
                <div class="container">
                    <div class="section-title-area2">
                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration="1s">Car Brand</p>
                        <h2 class="section-title cw wow move-right">Our Premium <span>Brands</span></h2>
                    </div>
                    <div class="section-inner mt--80">
                        <ul>
                            <li class="wow fadeInUp" data-wow-delay=".2s" data-wow-duration="1s"><img src="assets/images/brand/01.svg" style="width:80%;" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay=".4s" data-wow-duration="1s"><img src="assets/images/brand/02.svg" style="width:80%;" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay=".6s" data-wow-duration="1s"><img src="assets/images/brand/03.svg" style="width:80%;" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay=".8s" data-wow-duration="1s"><img src="assets/images/brand/04.svg" style="width:80%;" alt=""></li>
                        </ul>
                        <ul>
                            <li class="wow fadeInUp" data-wow-delay="1s" data-wow-duration="1s"><img src="assets/images/brand/05.png" style="width:80%;" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay="1.2s" data-wow-duration="1s"><img src="assets/images/brand/06.png"style="width:70%;" alt=""></li>
                            <li class="wow fadeInUp" data-wow-delay="1.4s" data-wow-duration="1s"><img src="assets/images/brand/07.png" style="width:80%;" alt=""></li>
                        </ul>
                    </div>
                </div>
            </section>
            <!-- Brand Area End -->

            <!-- Static Area Start -->
            <section class="rts-statistics-area rts-section-gapTop  mb--120">
                <div class="container">
                    <div class="section-title-area">
                        <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Our Statistics</p>
                        <h2 class="section-title wow move-right">
                            Countdown to Clarity: Don’t Miss Out on Trusted <span>Vehicle</span> Reports
                           
                        </h2>
                    </div>
                    <div class="section-inner mt--60">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="left-text">
                                    <p class="desc">Welcome to Epicvincheck – Where Transparency Drives Every Purchase. Get Detailed Vehicle History Reports to Make Informed Decisions.
                                    </p>
                                   
                                </div>
                            </div>
                            <div class="col-lg-8">
                                <div class="right-content">
                                    <div class="counter-inner">
                                        <div class="inner wow zoomIn" data-wow-delay=".2s" data-wow-duration="1s">
                                            <div class="icon">
                                                <img src="assets/images/counter/icon-01.svg" width="74" alt="">
                                            </div>
                                            <div class="text">
                                                <h3 class="title"><span class="counter">4</span><span>+</span></h3>
                                                <p class="desc">Years of Car Report Industry</p>
                                            </div>
                                        </div>
                                        <div class="inner wow zoomIn" data-wow-delay=".4s" data-wow-duration="1s">
                                            <div class="icon">
                                                <img src="assets/images/counter/icon-02.svg" alt="">
                                            </div>
                                            <div class="text">
                                                <h3 class="title"><span class="counter">2500</span><span>K</span></h3>
                                                <p class="desc">user’s  Review</p>
                                            </div>
                                        </div>
                                        <div class="inner wow zoomIn" data-wow-delay=".6s" data-wow-duration="1s">
                                            <div class="icon" style="width:50px">
                                                <img src="assets/images/counter/icon-03.svg" alt="">
                                            </div>
                                            <div class="text">
                                                <h3 class="title"><span class="counter">15</span><span>+</span></h3>
                                                <p class="desc">Countries Vehicle history data</p>
                                            </div>
                                        </div>
                                        <div class="inner wow zoomIn" data-wow-delay=".8s" data-wow-duration="1s">
                                            <div class="icon">
                                                <img src="assets/images/counter/icon-04.svg" alt="">
                                            </div>
                                            <div class="text">
                                                <h3 class="title"><span class="counter">99</span><span>%</span></h3>
                                                <p class="desc">Auto Data Inspection customers</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="shape">
                    <img src="assets/images/about/line.svg" alt="">
                </div>
            </section>
            <!-- Static Area End -->

            <section class="rts-testimonials-area area-2 rts-section-gap">
                <div class="bg-shape-area">
                </div>
                <div class="shape wow slideInLeft" data-wow-delay=".5s" data-wow-duration="2s">
                    <img src="assets/images/testimonials/03.webp" width="1107" alt="">
                </div>
                <div class="container">
                    <div class="section-inner">
                        <div class="row align-items-center justify-content-end">
                            <div class="col-xl-5">
                                <div class="section-title-area">
                                    <p class="sub-title wow fadeInUp" data-wow-delay=".1s" data-wow-duration=".8s">Testimonial</p>
                                    <h2 class="section-title wow move-right">What Our <span>Client</span> Says
                                    </h2>
                                </div>
                                <div class="slider-inner mt--50">
                                    <div class="swiper testimonialSlider">
                                        <div class="swiper-wrapper">
                                            <div class="swiper-slide">
                                                <div class="review-wrapper">
                                                    <p class="desc">
                                                    Compared to other services, Epicvincheck offers the best value. Their reports are detailed, accurate, and affordable. A must-have for any buyer!
                                                    </p>
                                                   
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="review-wrapper">
                                                    <p class="desc">
                                                    I had a few questions before purchasing my report, and their 24/7 support team was incredibly helpful. Exceptional service!
                                                    </p>
                                                   
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="review-wrapper">
                                                    <p class="desc">
                                                    Epicvincheck provided me with a detailed vehicle history report that helped me avoid a costly mistake. Their accuracy and transparency made all the difference!
                                                    </p>
                                                    
                                                </div>
                                            </div>
                                            <div class="swiper-slide">
                                                <div class="review-wrapper">
                                                    <p class="desc">
                                                    The VIN check process was smooth and fast. I got my report instantly, and it helped me make a confident purchase. Highly recommend!
                                                    </p>
                                                    
                                                </div>
                                            </div>
                                        
                                        </div>
                                    </div>
                                    <div class="swiper-pagination-4"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Testimonials Area End -->

        </div>
    </div>

  
    <?php include("footer.php");?>





</body>


</html>