<?php
include "db_connect.php" 
?>
<!DOCTYPE php>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>Sania Henna</title>

    <!-- Favicon -->
    <link rel="icon" href="img/core-img/leaf.png">

    <!-- Core Stylesheet -->
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <!-- Preloader -->
    <div class="preloader d-flex align-items-center justify-content-center">
        <div class="preloader-circle"></div>
        <div class="preloader-img">
            <img src="img/core-img/leaf.png" alt="">
        </div>
    </div>

    <!-- ##### Header Area Start ##### -->
    <header class="header-area">
    <style>
        /* Logo Fix CSS */
        .navbar-brand-img {
            max-height: 70px;
            width: auto;
            height: auto;
        }
        
        /* Product Image Fix */
        .product-img img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
            position: relative;
            z-index: 1;
        }

        .product-img {
            position: relative;
            cursor: pointer;
        }

        .single-product-area {
            margin: 15px 10px;
        }

        .row {
            row-gap: 25px;
        }
        
        /* Gallery Fix */
        .alazea-portfolio {
            margin: 0 !important;
            display: flex;
            flex-wrap: wrap;
        }

        .single_portfolio_item {
            padding: 0 !important;
            margin: 0 !important;
            flex: 0 0 25%;
            max-width: 25%;
            height: 300px;
            position: relative;
            overflow: hidden;
        }

        .portfolio-thumbnail {
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container-fluid {
            padding: 0 !important;
        }

        .row {
            margin: 0 !important;
        }

        .col-12, .col-sm-6, .col-lg-3 {
            padding: 0 !important;
        }

        .portfolio-hover-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .single_portfolio_item:hover .portfolio-hover-overlay {
            opacity: 1;
        }

        .port-hover-text h3 {
            color: white !important;
            text-align: center;
            padding: 0 15px;
            font-size: 16px;
            line-height: 1.3;
        }

        /* Responsive Fixes */
        @media (max-width: 991px) {
            .single_portfolio_item {
                flex: 0 0 50%;
                max-width: 50%;
                height: 250px;
            }
        }

        @media (max-width: 576px) {
            .single_portfolio_item {
                flex: 0 0 100%;
                max-width: 100%;
                height: 220px;
            }

            .port-hover-text h3 {
                font-size: 14px;
                padding: 0 10px;
            }
            
            .navbar-brand-img {
                max-height: 50px;
            }
        }
    </style>


        <!-- ***** Top Header Area ***** -->
        <div class="top-header-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="top-header-content d-flex align-items-center justify-content-between">
                            <!-- Top Header Content -->
                            <div class="top-header-meta">
                                <a href="mailto:Info@saniahennaproducts.com" data-toggle="tooltip" data-placement="bottom" title="Email Us"><i class="fa fa-envelope-o" aria-hidden="true"></i> <span>Email: Info@saniahennaproducts.com</span></a>
                                <a href="https://wa.me/923008378078" target="_blank" data-toggle="tooltip" data-placement="bottom" title="Chat on WhatsApp"><i class="fa fa-phone" aria-hidden="true"></i> <span>WhatsApp: +923008378078</span></a>
                            </div>

                            <!-- Top Header Content -->
                            <div class="top-header-meta d-flex">
                                <!-- Language Dropdown -->
                                <div class="language-dropdown">
                                    <div class="dropdown">
                                    </div>
                                </div>
                                <!-- Login -->
                                <div class="login">
                                    <a href="login.php"><i class="fa fa-user" aria-hidden="true"></i> <span>Login</span></a>
                                </div>
                                <!-- Cart -->
                                <div class="cart">
                                    <a href="cart.php"><i class="fa fa-shopping-cart" aria-hidden="true"></i> <span>Cart <span class="cart-quantity">(0)</span></span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ***** Navbar Area ***** -->
        <div class="alazea-main-menu">
            <div class="classy-nav-container breakpoint-off">
                <div class="container">
                    <!-- Menu -->
                    <nav class="classy-navbar justify-content-between" id="alazeaNav">

                        <!-- Nav Brand - FIXED LOGO -->
                        <a href="index.php" class="nav-brand">
                            <img src="img/logo2.png" alt="Sania Henna" class="navbar-brand-img">
                        </a>

                        <!-- Navbar Toggler -->
                        <div class="classy-navbar-toggler">
                            <span class="navbarToggler"><span></span><span></span><span></span></span>
                        </div>

                        <!-- Menu -->
                        <div class="classy-menu">

                            <!-- Close Button -->
                            <div class="classycloseIcon">
                                <div class="cross-wrap"><span class="top"></span><span class="bottom"></span></div>
                            </div>

                            <!-- Navbar Start -->
                            <div class="classynav">
                                <ul>
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="about.php">About</a></li>
                                    <li><a href="portfolio.php">Gallery</a></li>
                                    <li><a href="shop.php">Products</a></li>
                                    <li><a href="contact.php">Contact</a></li>
                                </ul>

                                <!-- Search Icon -->
                                <div id="searchIcon">
                                    <i class="fa fa-search" aria-hidden="true"></i>
                                </div>

                            </div>
                            <!-- Navbar End -->
                        </div>
                    </nav>

                    <!-- Search Form -->
                    <div class="search-form">
                        <form action="#" method="get">
                            <input type="search" name="search" id="search" placeholder="Type keywords &amp; press enter...">
                            <button type="submit" class="d-none"></button>
                        </form>
                        <!-- Close Icon -->
                        <div class="closeIcon"><i class="fa fa-times" aria-hidden="true"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!-- ##### Header Area End ##### -->

    <!-- ##### Hero Area Start ##### -->
    <section class="hero-area">
        <div class="hero-post-slides owl-carousel">

            <!-- Single Hero Post -->
            <div class="single-hero-post bg-overlay">
                <!-- Post Image -->
                <div class="slide-img bg-img" style="background-image: url(img/banner.jpg);"></div>
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <!-- Post Content -->
                            <div class="hero-slides-content text-center">
                                <h2>Mehndi – A Natural Art of Beauty and Tradition</h2>
                                <p>Mehndi, derived from the leaves of the henna plant, has been cherished for centuries as a symbol of beauty, love, and celebration. Its deep, earthy color and soothing fragrance bring a touch of nature to every design, whether for weddings, festivals, or simple self-expression. Let your hands tell a story with the timeless elegance of mehndi.</p>

                                <div class="welcome-btn-group">
                                    <a href="#" class="btn alazea-btn mr-30">GET STARTED</a>
                                    <a href="#" class="btn alazea-btn active">CONTACT US</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Single Hero Post -->
            <div class="single-hero-post bg-overlay">
                <!-- Post Image -->
                <div class="slide-img bg-img" style="background-image: url(img/banner-2.jpg);"></div>
                <div class="container h-100">
                    <div class="row h-100 align-items-center">
                        <div class="col-12">
                            <!-- Post Content -->
                            <div class="hero-slides-content text-center">
                                <h2>Mehndi – A Natural Art of Beauty and Tradition</h2>
                                <p>Mehndi, derived from the leaves of the henna plant, has been cherished for centuries as a symbol of beauty, love, and celebration. Its deep, earthy color and soothing fragrance bring a touch of nature to every design, whether for weddings, festivals, or simple self-expression. Let your hands tell a story with the timeless elegance of mehndi.</p>

                                <div class="welcome-btn-group">
                                    <a href="#" class="btn alazea-btn mr-30">GET STARTED</a>
                                    <a href="contact.php" class="btn alazea-btn active">CONTACT US</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <!-- ##### Hero Area End ##### -->
    <!-- ##### Product Area Start ##### -->
    <section class="new-arrivals-products-area bg-gray section-padding-100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2>NEW ARRIVALS</h2>
                        <p>We have the latest products, it must be exciting for you</p>
                    </div>
                </div>
            </div>

            <div class="row">

<!-- Single Product Area -->
<div class="col-12 col-sm-6 col-lg-3">
  <div class="single-product-area mb-50 wow fadeInUp" data-wow-delay="100ms">
    <a href="shop-detail.php?id=1" class="product-link">
      <!-- Product Image -->
      <div class="product-img">
        <img src="img/index-img/portfolio-img/img-1.jpg" alt="Henna Cone">
      </div>
    </a>

    <!-- Product Info -->
    <div class="product-info mt-15 text-center">
      <a href="shop-detail.php">
        <p>AL JANNAT BRIDAL CONE MEHNDI</p>
      </a>
      <h6>Rs 600</h6>
    </div>
  </div>
</div>


<!-- Single Product Area -->
<div class="col-12 col-sm-6 col-lg-3">
  <div class="single-product-area mb-50 wow fadeInUp" data-wow-delay="100ms">
    <a href="shop-detail.php?id=8" class="product-link">
      <!-- Product Image -->
      <div class="product-img">
        <img src="img/index-img/portfolio-img/img-8.jpg" alt="Henna Cone">
      </div>
    </a>

    <!-- Product Info -->
    <div class="product-info mt-15 text-center">
      <a href="shop-detail.php">
        <p>AL JANNAT PURE HENNA HAIR COLOR 200 GM</p>
      </a>
      <h6>Rs 360</h6>
    </div>
  </div>
</div>

<!-- Single Product Area -->
<div class="col-12 col-sm-6 col-lg-3">
  <div class="single-product-area mb-50 wow fadeInUp" data-wow-delay="100ms">
    <a href="shop-detail.php?id=9" class="product-link">
      <!-- Product Image -->
      <div class="product-img">
        <img src="img/index-img/portfolio-img/img-9.jpg" alt="Henna Cone">
      </div>
    </a>

    <!-- Product Info -->
    <div class="product-info mt-15 text-center">
      <a href="shop-detail.php">
        <p>AL BUSHRA DARK BROWN HENNA POWDER</p>
      </a>
      <h6>Rs 360</h6>
    </div>
  </div>
</div>

<!-- Single Product Area -->
<div class="col-12 col-sm-6 col-lg-3">
  <div class="single-product-area mb-50 wow fadeInUp" data-wow-delay="100ms">
    <a href="shop-detail.php?id=12" class="product-link">
      <!-- Product Image -->
      <div class="product-img">
        <img src="img/index-img/portfolio-img/img-12.jpg" alt="Henna Cone">
      </div>
    </a>

    <!-- Product Info -->
    <div class="product-info mt-15 text-center">
      <a href="shop-detail.php">
        <p>AL ZOHRA DARK BROWN HENNA POWDER</p>
      </a>
      <h6>Rs 250</h6>
    </div>
  </div>
</div>

                <div class="col-12 text-center">
                    <a href="shop.php" class="btn alazea-btn">View All</a>
                </div>

            </div>
        </div>
    </section>
<style>
.product-img img {
  width: 100%;
  height: 250px; /* adjust height as needed */
  object-fit: cover; /* ensures images don’t stretch */
  border-radius: 8px; /* optional: gives smooth corners */
  position: relative;
  z-index: 1;
}

.product-img {
  position: relative;
  cursor: pointer;
}

/* Add spacing between product cards */
.single-product-area {
  margin: 15px 10px; /* top-bottom 15px, left-right 10px */
}

/* Optional: adjust row gap for extra control */
.row {
  row-gap: 25px; /* adds vertical gap between rows */
}
</style>

<!-- ##### Portfolio Area Start ##### -->
<section class="alazea-portfolio-area section-padding-100-0">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <!-- Section Heading -->
                <div class="section-heading text-center">
                    <a href="portfolio.php"><h2>OUR GALLERY</h2></a>
                    <p>We devote all of our experience and efforts for creation</p>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12">
                <div class="alazea-portfolio-filter">
                    <!-- <div class="portfolio-filter">
                        <button class="btn active" data-filter="*">All</button>
                        <button class="btn" data-filter=".design">Henna Hair Color</button>
                        <button class="btn" data-filter=".garden">Henna Cone</button>
                    </div> -->
                </div>
            </div>
        </div>

        <div class="row alazea-portfolio m-0">
            <!-- All portfolio items with consistent structure -->
            <div class="col-12 col-lg-3 single_portfolio_item design home-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-17.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-18.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-19.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item design home-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-20.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item design home-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-21.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-22.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-23.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-6 single_portfolio_item home-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-24.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
/* Base gallery layout */
.alazea-portfolio {
  margin: 0 !important;
  display: flex;
  flex-wrap: wrap;
}

.single_portfolio_item {
  padding: 0 !important;
  margin: 0 !important;
  flex: 0 0 25%; /* Default: 4 per row on desktop */
  max-width: 25%;
  height: 300px;
  position: relative;
  overflow: hidden;
}

.portfolio-thumbnail {
  height: 100%;
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
}

/* Remove container gaps */
.container-fluid {
  padding: 0 !important;
}

.row {
  margin: 0 !important;
}

.col-12, .col-sm-6, .col-lg-3 {
  padding: 0 !important;
}

/* Hover effect */
.portfolio-hover-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.3s ease;
}

.single_portfolio_item:hover .portfolio-hover-overlay {
  opacity: 1;
}

.port-hover-text h3 {
  color: white !important;
  text-align: center;
  padding: 0 15px;
  font-size: 16px;
  line-height: 1.3;
}

/* ✅ Responsive Fixes */

/* Tablets (2 per row) */
@media (max-width: 991px) {
  .single_portfolio_item {
    flex: 0 0 50%;
    max-width: 50%;
    height: 250px; /* slightly smaller */
  }
}

/* Mobile (1 per row) */
@media (max-width: 576px) {
  .single_portfolio_item {
    flex: 0 0 100%;
    max-width: 100%;
    height: 220px; /* adjust height for better fit */
  }

  .port-hover-text h3 {
    font-size: 14px;
    padding: 0 10px;
  }
}
</style>

</style>
    <!-- ##### Portfolio Area End ##### -->


    <!-- ##### Service Area Start ##### -->
    <section class="our-services-area bg-gray section-padding-100-0">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2>OUR SERVICES</h2>
                        <p>We provide the perfect service for you.</p>
                    </div>
                </div>
            </div>

            <div class="row justify-content-between">
                <div class="col-12 col-lg-5">
                    <div class="alazea-service-area mb-100">

                        <!-- Single Service Area -->
                        <div class="single-service-area d-flex align-items-center wow fadeInUp" data-wow-delay="100ms">
                            <!-- Icon -->
                            <div class="service-icon mr-30">
                                <img src="img/core-img/s2.png" alt="">
                            </div>
                            <!-- Content -->
                            <div class="service-content">
                                <h5>Herbal Hair Oil</h5>
                                <p>Our nourishing herbal hair oil strengthens roots, reduces hair fall, and adds natural shine for healthy, beautiful hair.</p>
                            </div>
                        </div>

                        <!-- Single Service Area -->
                        <div class="single-service-area d-flex align-items-center wow fadeInUp" data-wow-delay="300ms">
                            <!-- Icon -->
                            <div class="service-icon mr-30">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 660 660"><!--!Font Awesome Free v7.1.0 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.--><path fill="#70c745" d="M96 96C573.6 96 462.6 413.3 463.1 462.3L544 544L518 544L447.6 472.8C408.6 477 323.2 507.3 233.2 435.8C143 364.3 148 278.7 96 96zM175.7 142C126 118.5 170.5 151.2 170.5 151.2C215.7 182.4 236.5 224.9 260.7 271.1C292.2 331.3 339.7 410.8 404.9 438.8C469.9 466.8 439.1 451.3 410.9 430.3C382.7 409.1 342.7 343.3 319.9 300.1C288.2 240.1 258.9 181.5 175.7 142z"/></svg>
                            </div>
                            <!-- Content -->
                            <div class="service-content">
                                <h5>Naturally Henna Cone</h5>
                                <p>Our naturally made henna cones are crafted from pure henna leaves, providing rich color, smooth application, and a long-lasting, chemical-free stain.</p>
                                </div>

                        </div>

                        <!-- Single Service Area -->
                         <div class="single-service-area d-flex align-items-center wow fadeInUp" data-wow-delay="500ms">
                         <!-- Icon -->
                           <div class="service-icon mr-30">
                           <img src="img/core-img/s3.png" alt="">
                           </div>
                              <!-- Content -->
                           <div class="service-content">
        <h5>Natural Leaf-Based Product</h5>
        <p>Our product is made from naturally sourced leaves, ensuring pure, chemical-free, and effective results for your beauty and care needs.</p>
                          </div>
                        </div>


                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="alazea-video-area bg-overlay mb-100">
                        <img src="img/index-img/ser-img1.jpg" alt="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Service Area End ##### -->

    <!-- ##### About Area Start ##### -->
    <section class="about-us-area section-padding-100-0">
        <div class="container">
            <div class="row justify-content-between">
                <div class="col-12 col-lg-5">
                    <!-- Section Heading -->
                    <div class="section-heading">
                        <h2>ABOUT US</h2>
                        <p>We are leading in the natural henna and herbal care industry.</p>
                    </div>
                        <p>We specialize in crafting 100% natural henna products made from freshly ground leaves. Our mission is to deliver pure, chemical-free henna that enhances your beauty naturally — from traditional mehndi cones to nourishing hair care solutions.</p>


                    <!-- Progress Bar Content Area -->
<div class="alazea-progress-bar mb-50">
    <!-- Single Progress Bar -->
    <div class="single_progress_bar">
        <p>Henna Cone Making</p>
        <div id="bar1" class="barfiller">
            <div class="tipWrap">
                <span class="tip"></span>
            </div>
            <span class="fill" data-percentage="90"></span>
        </div>
    </div>

    <!-- Single Progress Bar -->
    <div class="single_progress_bar">
        <p>Natural Ingredient Selection</p>
        <div id="bar2" class="barfiller">
            <div class="tipWrap">
                <span class="tip"></span>
            </div>
            <span class="fill" data-percentage="85"></span>
        </div>
    </div>

    <!-- Single Progress Bar -->
    <div class="single_progress_bar">
        <p>Henna Paste Quality</p>
        <div id="bar3" class="barfiller">
            <div class="tipWrap">
                <span class="tip"></span>
            </div>
            <span class="fill" data-percentage="95"></span>
        </div>
    </div>

    <!-- Single Progress Bar -->
    <div class="single_progress_bar">
        <p>Customer Satisfaction</p>
        <div id="bar4" class="barfiller">
            <div class="tipWrap">
                <span class="tip"></span>
            </div>
            <span class="fill" data-percentage="80"></span>
        </div>
    </div>
</div>
</div>

<div class="col-12 col-lg-6">
    <div class="alazea-benefits-area">
        <div class="row">
            <!-- Single Benefits Area -->
            <div class="col-12 col-sm-6">
                <div class="single-benefits-area">
                    <img src="img/core-img/b1.png" alt="">
                    <h5>Pure & Quality Henna</h5>
                    <p>We ensure the best quality henna made from freshly picked leaves to give deep, rich, and long-lasting color.</p>
                </div>
            </div>

            <!-- Single Benefits Area -->
            <div class="col-12 col-sm-6">
                <div class="single-benefits-area">
                    <img src="img/core-img/b2.png" alt="">
                    <h5>Customer Care</h5>
                    <p>Our team provides perfect service — from product selection to delivery — ensuring a smooth experience every time.</p>
                </div>
            </div>

            <!-- Single Benefits Area -->
            <div class="col-12 col-sm-6">
                <div class="single-benefits-area">
                    <img src="img/core-img/b3.png" alt="">
                    <h5>100% Natural Ingredients</h5>
                    <p>Every product is made with 100% natural henna and herbal blends — no chemicals, just pure nature.</p>
                </div>
            </div>

            <!-- Single Benefits Area -->
            <div class="col-12 col-sm-6">
                <div class="single-benefits-area">
                    <img src="img/core-img/b4.png" alt="">
                    <h5>Eco-Friendly Production</h5>
                    <p>We care for the environment by using sustainable processes and eco-friendly packaging for all henna products.</p>
                </div>
            </div>
        </div>
    </div>
</div>

        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="border-line"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### About Area End ##### -->

<script>
// Fix gallery layout on load
document.addEventListener('DOMContentLoaded', function() {
    // Remove any gaps in portfolio
    const portfolioItems = document.querySelectorAll('.single_portfolio_item');
    portfolioItems.forEach(item => {
        item.style.margin = '0';
        item.style.padding = '0';
    });
    
    // Force 4 items per row
    const portfolioContainer = document.querySelector('.alazea-portfolio');
    if (portfolioContainer) {
        portfolioContainer.style.margin = '0';
        portfolioContainer.style.display = 'flex';
        portfolioContainer.style.flexWrap = 'wrap';
    }
});

// Fix layout after filter
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('portfolio-filter') || e.target.closest('.portfolio-filter')) {
        setTimeout(() => {
            const portfolioItems = document.querySelectorAll('.single_portfolio_item');
            portfolioItems.forEach(item => {
                item.style.margin = '0';
                item.style.padding = '0';
            });
        }, 100);
    }
});
</script>
    

    

    <!-- ##### Subscribe Area Start ##### -->
    <section class="subscribe-newsletter-area" style="background-image: url(img/bg-img/subscribe.png);">
        <div class="container">
            <div class="row align-items-center justify-content-between">
                <div class="col-12 col-lg-5">
                    <!-- Section Heading -->
                    <div class="section-heading mb-0">
                        <h2>Join the Newsletter</h2>
                        <p>Subscribe to our newsletter and get 10% off your first purchase</p>
                    </div>
                </div>
                <div class="col-12 col-lg-6">
                    <div class="subscribe-form">
                        <form action="#" method="get">
                            <input type="email" name="subscribe-email" id="subscribeEmail" placeholder="Enter your email">
                            <button type="submit" class="btn alazea-btn">SUBSCRIBE</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subscribe Side Thumbnail -->
        <div class="subscribe-side-thumb wow fadeInUp" data-wow-delay="500ms">
            <img class="first-img" src="img/core-img/leaf.png" alt="">
        </div>
    </section>
    <!-- ##### Subscribe Area End ##### -->

<section class="contact-area section-padding-100-0">
    <div class="container">
        <div class="row">
            <!-- Contact Form -->
            <div class="col-12 col-lg-6">
                <div class="contact-form-area mb-100">
                    <h2>GET IN TOUCH</h2>
                    <p>Send us a message, we will call back later</p>
                    <form action="#" method="post">
                        <input type="text" name="name" class="form-control" placeholder="Your Name">
                        <input type="email" name="email" class="form-control" placeholder="Your Email">
                        <input type="text" name="subject" class="form-control" placeholder="Subject">
                        <textarea name="message" class="form-control" placeholder="Message"></textarea>
                        <button type="submit" class="btn alazea-btn mt-15">SEND MESSAGE</button>
                    </form>
                </div>
            </div>

            <!-- Google Map + Address -->
            <div class="col-12 col-lg-6">
                <div class="map-area mb-100">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3478.7645473068713!2d68.10939377530661!3d26.93725877663301!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39357f79f9067901%3A0xddad479280ab342d!2sSania%20Henna%20Products!5e0!3m2!1sen!2s!4v1728392290000!5m2!1sen!2s" 
                        width="100%" 
                        height="400" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ##### Footer Area Start ##### -->
<footer class="footer-area bg-img" style="background-image: url(img/bg-img/3.jpg);">
    <!-- Main Footer Area -->
    <div class="main-footer-area">
        <div class="container">
            <div class="row">

                <!-- Single Footer Widget -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single-footer-widget">
                        <div class="footer-logo mb-30">
                            <!-- Footer Logo - PROPERLY ADJUSTED -->
                            <a href="index.php" class="footer-brand">
                                <img src="img/logo-img.jpg" alt="Sania Henna" class="footer-logo-img" style="max-height: 80px; width: auto;">
                            </a>
                        </div>
                        <p>“Enhance your natural beauty with the timeless touch of pure henna.” 🌿</p>
                        <div class="social-info">
                            <a href="https://www.facebook.com/share/16jmKP1cPt/"><i class="fa fa-facebook" aria-hidden="true"></i></a>
                            <a href="https://www.youtube.com/"><i class="fa fa-youtube" aria-hidden="true"></i></a>
                            <a href="#"><i class="fa fa-google-plus" aria-hidden="true"></i></a>
                            <a href="https://www.instagram.com/"><i class="fa fa-instagram" aria-hidden="true"></i></a>
                            <a href="https://pk.linkedin.com/"><i class="fa fa-linkedin" aria-hidden="true"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Single Footer Widget -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single-footer-widget">
                        <div class="widget-title">
                            <h5>QUICK LINK</h5>
                        </div>
                        <nav class="widget-nav">
                            <ul>
                                <li><a href="terms&cond.php">Purchase</a></li>
                                <li><a href="terms&cond.php">FAQs</a></li>
                                <li><a href="terms&cond.php">Payment</a></li>
                                <li><a href="terms&cond.php">News</a></li>
                                <li><a href="terms&cond.php">Return</a></li>
                                <li><a href="terms&cond.php">Advertise</a></li>
                                <li><a href="terms&cond.php">Shipping</a></li>
                                <li><a href="terms&cond.php">Career</a></li>
                                <li><a href="terms&cond.php">Orders</a></li>
                                <li><a href="terms&cond.php">Policities</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>

                <!-- Single Footer Widget -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single-footer-widget">
                        <div class="widget-title">
                            <h5>BEST SELLER</h5>
                        </div>

                        <!-- Single Best Seller Products -->
                        <div class="single-best-seller-product d-flex align-items-center">
                            <div class="product-thumbnail">
                                <a href=""><img src="img/index-img/portfolio-img/img-1.jpg" alt=""></a>
                            </div>
                            <div class="product-info">
                                <a href="">AL JANNAT BRIDAL CONE MEHNDI</a>
                                <p>Rs 600</p>
                            </div>
                        </div>

                        <!-- Single Best Seller Products -->
                        <div class="single-best-seller-product d-flex align-items-center">
                            <div class="product-thumbnail">
                                <a href=""><img src="img/index-img/portfolio-img/img-8.jpg" alt=""></a>
                            </div>
                            <div class="product-info">
                                <a href="">AL JANNAT PURE HENNA HAIR COLOR 200 GM</a>
                                <p>Rs 360</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Single Footer Widget -->
                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="single-footer-widget">
                        <div class="widget-title">
                            <h5>CONTACT</h5>
                        </div>

                        <div class="contact-information">
                            <p><span>Address:</span>Shop no 20 rizwan market khajoor bazar karachi</p>
                            <p><span>Phone:</span> +923008378078</p>
                            <p><span>Email:</span> Info@saniahennaproducts.com</p>
                            <p><span>Open hours:</span> Mon - Sun: 8 AM to 9 PM</p>
                            <p><span>Happy hours:</span> Sat: 2 PM to 4 PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom Area -->
    <div class="footer-bottom-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="border-line"></div>
                </div>
                <!-- Copywrite Text -->
                <div class="col-12 col-md-6">
                    <div class="copywrite-text">
                        <p>&copy; <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                         Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved</a>
                         <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                         </p>
                    </div>
                </div>
                <!-- Footer Nav -->
                <div class="col-12 col-md-6">
                    <div class="footer-nav">
                        <nav>
                            <ul>
                                <li><a href="index.php">Home</a></li>
                                <li><a href="about.php">About</a></li>
                                <li><a href="product.php">Shop</a></li>
                                <li><a href="blog.php">Blog</a></li>
                                <li><a href="contact.php">Contact</a></li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- ##### Footer Area End ##### -->

<style>
/* Footer Logo Styling */
.footer-logo-img {
    max-height: 80px;
    width: auto;
    height: auto;
    display: block;
}

.footer-brand {
    display: inline-block;
}

/* Responsive Footer Logo */
@media (max-width: 768px) {
    .footer-logo-img {
        max-height: 70px;
    }
}

@media (max-width: 576px) {
    .footer-logo-img {
        max-height: 60px;
    }
}
</style>

    <!-- ##### All Javascript Files ##### -->
    <!-- jQuery-2.2.4 js -->
    <script src="js/jquery/jquery-2.2.4.min.js"></script>
    <!-- Popper js -->
    <script src="js/bootstrap/popper.min.js"></script>
    <!-- Bootstrap js -->
    <script src="js/bootstrap/bootstrap.min.js"></script>
    <!-- All Plugins js -->
    <script src="js/plugins/plugins.js"></script>
    <!-- Active js -->
    <script src="js/active.js"></script>
</body>

</html>

