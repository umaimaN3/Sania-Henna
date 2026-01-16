<?php
include "db_connect.php"
?>
<!DOCTYPE html>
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
    <link rel="icon" href="img/core-img/favicon.ico">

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

    <!-- ##### Breadcrumb Area Start ##### -->
    <div class="breadcrumb-area">
        <!-- Top Breadcrumb Area -->
        <div class="top-breadcrumb-area bg-img bg-overlay d-flex align-items-center justify-content-center" style="background-image: url(img/allpage-banner.jpg);">
            <h2>SHOP DETAILS</h2>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="fa fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item"><a href="#">Shop</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Shop Details</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Breadcrumb Area End ##### -->

    <!-- ##### Single Product Details Area Start ##### -->
    <section class="single_product_details_area mb-50">
        <div class="produts-details--content mb-50">
            <div class="container">
                <div class="row justify-content-between">

                    <div class="col-12 col-md-6 col-lg-5">
                        <div class="single_product_thumb">
                            <div id="product_details_slider" class="carousel slide" data-ride="carousel">
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img class="d-block w-100" src="" alt="1">
                                    </div>
                                    <!-- <div class="carousel-item">
                                        <img class="d-block w-100" src="" alt="1">
                                    </div>
                                    <div class="carousel-item">
                                        <img class="d-block w-100" src="" alt="1">
                                    </div> -->
                                </div>
                                <!-- <ol class="carousel-indicators">
                                    <li class="active" data-target="#product_details_slider" data-slide-to="0" style="background-image: url();">
                                    </li>
                                    <li data-target="#product_details_slider" data-slide-to="1" style="background-image: url();">
                                    </li>
                                    <li data-target="#product_details_slider" data-slide-to="2" style="background-image: url();">
                                    </li>
                                </ol> -->
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <div class="single_product_desc">
                            <h4 class="title">PURE MEHANDI</h4>
                            <h4 class="price">Rs 180</h4>
                            <div class="short_overview">
                                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Phasellus pellem malesuada in nibh selama euismod. Curabitur a rhoncus dui. Nunc lobortis cursus magna utrum faucibus. Vivamus justo nibh, pharetra non risus accumsan, tincidunt suscipit leo.</p>
                            </div>

                            <div class="cart--area d-flex flex-wrap align-items-center">
                                <!-- Add to Cart Form -->
                                <form class="cart clearfix d-flex align-items-center" method="post">
                                    <div class="quantity">
                                        <span class="qty-minus" onclick="var effect = document.getElementById('qty'); var qty = effect.value; if( !isNaN( qty ) &amp;&amp; qty &gt; 1 ) effect.value--;return false;"><i class="fa fa-minus" aria-hidden="true"></i></span>
                                        <input type="number" class="qty-text" id="qty" step="1" min="1" max="12" name="quantity" value="1">
                                        <span class="qty-plus" onclick="var effect = document.getElementById('qty'); var qty = effect.value; if( !isNaN( qty )) effect.value++;return false;"><i class="fa fa-plus" aria-hidden="true"></i></span>
                                    </div>
                                    <button type="submit" name="addtocart" value="5" class="btn alazea-btn ml-15">Add to cart</button>
                                </form>
                                <!-- Wishlist & Compare -->
                                <div class="wishlist-compare d-flex flex-wrap align-items-center">
                                    <a href="#" class="wishlist-btn ml-15"><i class="icon_heart_alt"></i></a>
                                    <a href="#" class="compare-btn ml-15"><i class="arrow_left-right_alt"></i></a>
                                </div>
                            </div>

                            <div class="products--meta">
                                <p><span>SKU:</span> <span>CT201807</span></p>
                                <p><span>Category:</span> <span>Outdoor Plants</span></p>
                                <p><span>Tags:</span> <span>plants, green, cactus </span></p>
                                <p>
                                    <span>Share on:</span>
                                    <span>
                                    <a href="#"><i class="fa fa-facebook"></i></a>
                                    <a href="#"><i class="fa fa-twitter"></i></a>
                                    <a href="#"><i class="fa fa-pinterest"></i></a>
                                    <a href="#"><i class="fa fa-google-plus"></i></a>
                                </span>
                                </p>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="product_details_tab clearfix">
                        <!-- Tabs -->
                        <ul class="nav nav-tabs" role="tablist" id="product-details-tab">
                            <li class="nav-item">
                                <a href="#description" class="nav-link active" data-toggle="tab" role="tab">Description</a>
                            </li>
                            <li class="nav-item">
                                <a href="#addi-info" class="nav-link" data-toggle="tab" role="tab">Additional Information</a>
                            </li>
                            <li class="nav-item">
                                <a href="#reviews" class="nav-link" data-toggle="tab" role="tab">Reviews <span class="text-muted">(1)</span></a>
                            </li>
                        </ul>
                        <!-- Tab Content -->
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane fade show active" id="description">
                                <div class="description_area">
                                    <p>At Sania Henna, we believe in celebrating the art of mehndi with care and authenticity. Our entire range — from bridal cones to natural powders — is made with 100% organic ingredients and completely free from chemicals like PPD, ammonia, and artificial dyes. This makes it safe for all skin types, ensuring a gentle yet long-lasting stain without irritation. The deep maroon-brown tones bring out the beauty of every design, whether it’s for weddings, Eid celebrations, parties, or everyday elegance.</p>

                                    <p>Each cone glides effortlessly across the skin, allowing you to create fine details, bold designs, and flawless patterns with ease. The color develops beautifully within hours and lasts for days, leaving behind a natural, rich hue that fades gradually and gracefully. Sania Henna is not only about decoration — it’s about tradition, self-expression, and joy. Every stroke tells a story, every stain carries a memory.</p>

                                    <p>Our henna can also be used as a natural hair treatment. It conditions, strengthens, and nourishes the hair while adding a subtle reddish-brown tint and natural shine. Whether you’re a bride preparing for your big day or someone who loves adding a touch of traditional beauty, Sania Henna promises premium quality, purity, and satisfaction with every use.</p>

                                    <p>Choose <strong>Sania Henna</strong> — because beauty deserves to be natural, authentic, and unforgettable.</p>

                                </div>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="addi-info">
                                <div class="additional_info_area">
                                    <p><strong>How long does the henna color last?</strong><br>
                                    <span>The color typically lasts 7–14 days depending on your skin type, care routine, and exposure to water or soap. For longer-lasting color, avoid washing the area for the first 6–8 hours after application.</span></p>

                                    <p><strong>Can I use Sania Henna on my hair?</strong><br>
                                    <span>Yes! Sania Henna is completely natural and can also be used to color and nourish hair. It strengthens roots, adds shine, and gives a beautiful reddish-brown tint naturally.</span></p>

                                    <p><strong>How should I store my henna cone or powder?</strong><br>
                                    <span>Store in a cool, dry place away from sunlight. For longer freshness, keep cones refrigerated and powders sealed tightly in an airtight container.</span></p>

                                    <p><strong>What should I do if my parcel arrives damaged?</strong><br>
                                    <span>If your order is damaged or missing an item, please contact our support team immediately with your order number and photos. We’ll replace or resolve the issue promptly.</span></p>

                                    <p><strong>How can I cancel or modify my order?</strong><br>
                                    <span>Orders can be canceled or modified within 24 hours of placing them. Simply reach out to our customer support with your order details before dispatch.</span></p>

                                </div>
                            </div>
                            <div role="tabpanel" class="tab-pane fade" id="reviews">
                                <div class="reviews_area">
                                    <ul>
                                        <li>
                                            <div class="single_user_review mb-15">
                                                <div class="review-rating">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <span>for Quality</span>
                                                </div>
                                                <div class="review-details">
                                                    <p>by <a href="#">Sara Khan</a> on <span>26 Aug 2025</span></p>
                                                </div>
                                            </div>
                                            <div class="single_user_review mb-15">
                                                <div class="review-rating">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <span>for Design</span>
                                                </div>
                                                <div class="review-details">
                                                    <p>by <a href="#">Ayesha Noor</a> on <span>18 Oct 2025</span></p>
                                                </div>
                                            </div>
                                            <div class="single_user_review">
                                                <div class="review-rating">
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <i class="fa fa-star" aria-hidden="true"></i>
                                                    <span>for Value</span>
                                                </div>
                                                <div class="review-details">
                                                    <p>by <a href="#">Fatima Ali</a> on <span>12 Sep 2025</span></p>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>

                                <div class="submit_a_review_area mt-50">
                                    <h4>Submit A Review</h4>
                                    <form action="#" method="post">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group d-flex align-items-center">
                                                    <span class="mr-15">Your Ratings:</span>
                                                    <div class="stars">
                                                        <input type="radio" name="star" class="star-1" id="star-1">
                                                        <label class="star-1" for="star-1">1</label>
                                                        <input type="radio" name="star" class="star-2" id="star-2">
                                                        <label class="star-2" for="star-2">2</label>
                                                        <input type="radio" name="star" class="star-3" id="star-3">
                                                        <label class="star-3" for="star-3">3</label>
                                                        <input type="radio" name="star" class="star-4" id="star-4">
                                                        <label class="star-4" for="star-4">4</label>
                                                        <input type="radio" name="star" class="star-5" id="star-5">
                                                        <label class="star-5" for="star-5">5</label>
                                                        <span></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="form-group">
                                                    <label for="name">Nickname</label>
                                                    <input type="email" class="form-control" id="name" placeholder="Nazrul">
                                                </div>
                                            </div>
                                            <div class="col-12 col-md-6">
                                                <div class="form-group">
                                                    <label for="options">Reason for your rating</label>
                                                    <select class="form-control" id="options">
                                                          <option>Quality</option>
                                                          <option>Value</option>
                                                          <option>Design</option>
                                                          <option>Price</option>
                                                          <option>Others</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label for="comments">Comments</label>
                                                    <textarea class="form-control" id="comments" rows="5" data-max-length="150"></textarea>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn alazea-btn">Submit Your Review</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Single Product Details Area End ##### -->

    <!-- ##### Related Product Area Start ##### -->
    <div class="related-products-area">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <!-- Section Heading -->
                    <div class="section-heading text-center">
                        <h2>Related Products</h2>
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
    <style>
        .product-img img {
    width: 100%;
    height: 250px; /* adjust height as needed */
    object-fit: cover; /* ensures images don’t stretch */
    border-radius: 8px; /* optional: gives smooth corners */
}
.product-img img {
  position: relative;
  z-index: 1;
}

.product-img {
  position: relative;
  cursor: pointer;
  .pointer-events: none;

}

    </style>

            </div>
        </div>
    </div>
    <!-- ##### Related Product Area End ##### -->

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
<!-- Add this script before the closing </body> tag in both shop-detail.php and cart.php -->


<script>
// Product Data - Henna Products
const products = {
    1: {
        id: 1,
        name: "AL JANNAT BRIDAL CONE MEHNDI",
        price: "Rs 600",
        originalPrice: "Rs 600",
        description: "Specially crafted for brides, this natural mehndi cone delivers a rich, dark stain with a smooth flow for intricate designs. Perfect for weddings and festive occasions.",
        shortDescription: "Premium bridal henna cone for deep color and elegant designs.",
        images: ["img/index-img/portfolio-img/img-1.jpg"],
        sku: "HN202501",
        category: "Henna Cones",
        tags: "bridal mehndi, cone henna, dark stain",
        inStock: true,
        stockQuantity: 15,
        features: ["Smooth Flow", "Deep Bridal Color", "100% Natural"]
    },
    2: {
        id: 2,
        name: "AL JANNAT BRIDAL CONE MEHNDI",
        price: "Rs 600",
        originalPrice: "Rs 600",
        description: "Specially crafted for brides, this natural mehndi cone delivers a rich, dark stain with a smooth flow for intricate designs. Perfect for weddings and festive occasions.",
        shortDescription: "Premium bridal henna cone for deep color and elegant designs.",
        images: ["img/index-img/portfolio-img/img-2.jpg"],
        sku: "HN202501",
        category: "Henna Cones",
        tags: "bridal mehndi, cone henna, dark stain",
        inStock: true,
        stockQuantity: 15,
        features: ["Smooth Flow", "Deep Bridal Color", "100% Natural"]
    },
    // 3: {
    //     id: 3,
    //     name: "AL JANNAT BRIDAL CONE MEHNDI",
    //     price: "Rs 600",
    //     originalPrice: "Rs 600",
    //     description: "Specially crafted for brides, this natural mehndi cone delivers a rich, dark stain with a smooth flow for intricate designs. Perfect for weddings and festive occasions.",
    //     shortDescription: "Premium bridal henna cone for deep color and elegant designs.",
    //     images: ["img/index-img/portfolio-img/img-3.jpg"],
    //     sku: "HN202501",
    //     category: "Henna Cones",
    //     tags: "bridal mehndi, cone henna, dark stain",
    //     inStock: true,
    //     stockQuantity: 15,
    //     features: ["Smooth Flow", "Deep Bridal Color", "100% Natural"]
    // },
    4: {
        id: 4,
        name: "AL JANNAT BRIDAL CONE MEHNDI",
        price: "Rs 600",
        originalPrice: "Rs 600",
        description: "Specially crafted for brides, this natural mehndi cone delivers a rich, dark stain with a smooth flow for intricate designs. Perfect for weddings and festive occasions.",
        shortDescription: "Premium bridal henna cone for deep color and elegant designs.",
        images: ["img/index-img/portfolio-img/img-4.jpg"],
        sku: "HN202501",
        category: "Henna Cones",
        tags: "bridal mehndi, cone henna, dark stain",
        inStock: true,
        stockQuantity: 15,
        features: ["Smooth Flow", "Deep Bridal Color", "100% Natural"]
    },
    5: {
        id: 5,
        name: "AL JANNAT SMALL BOX 25 GM PACK",
        price: "Rs 50",
        originalPrice: "Rs 50",
        description: "Pure henna hair color that deeply conditions while coloring your hair a natural reddish-brown tone with herbal nourishment.",
        shortDescription: "Herbal henna hair color for smooth and soft hair.",
        images: ["img/index-img/portfolio-img/img-5.jpg"],
        sku: "HN202505",
        category: "Henna Bulk Packs",
        tags: "henna large pack, salon use, bridal mehndi",
        inStock: true,
        stockQuantity: 10,
        features: ["Bulk Quantity", "Salon Quality", "Rich Natural Color"]
    },
    6: {
        id: 6,
        name: "AL JANNAT BRIDAL CONE MEHNDI",
        price: "Rs 600",
        originalPrice: "Rs 600",
        description: "Specially crafted for brides, this natural mehndi cone delivers a rich, dark stain with a smooth flow for intricate designs. Perfect for weddings and festive occasions.",
        shortDescription: "Premium bridal henna cone for deep color and elegant designs.",
        images: ["img/index-img/portfolio-img/img-6.jpg"],
        sku: "HN202501",
        category: "Henna Cones",
        tags: "bridal mehndi, cone henna, dark stain",
        inStock: true,
        stockQuantity: 15,
        features: ["Smooth Flow", "Deep Bridal Color", "100% Natural"]
    },
    7: {
        id: 7,
        name: "JANNAT PURE HENNA HAIR COLOR 200 GM",
        price: "Rs 100",
        originalPrice: "Rs 100",
        description: "Pure henna hair color that deeply conditions while coloring your hair a natural reddish-brown tone with herbal nourishment.",
        shortDescription: "Herbal henna hair color for smooth and soft hair.",
        images: ["img/index-img/portfolio-img/img-7.jpg"],
        sku: "HN202507",
        category: "Hair Color",
        tags: "pure henna, hair dye, herbal color",
        inStock: true,
        stockQuantity: 9,
        features: ["Deep Conditioning", "Natural Color", "Chemical-Free"]
    },
    8: {
        id: 8,
        name: "AL JANNAT PURE HENNA HAIR COLOR 200 GM",
        price: "Rs 360",
        originalPrice: "Rs 360",
        description: "Compact 12-dozen pack of henna cones ideal for party use, small events, or professional artists needing regular stock.",
        shortDescription: "Professional small pack of henna cones — smooth and rich color.",
        images: ["img/index-img/portfolio-img/img-8.jpg"],
        sku: "HN202508",
        category: "Henna Bulk Packs",
        tags: "henna small pack, professional mehndi, organic cones",
        inStock: true,
        stockQuantity: 11,
        features: ["Easy Application", "Natural Color", "Salon Ready"]
    },
    9: {
        id: 9,
        name: "AL BUSHRA DARK BROWN HENNA POWDER",
        price: "Rs 360",
        originalPrice: "Rs 360",
        description: "Rich dark brown henna powder that offers a long-lasting, deep tone while nourishing hair with natural herbs.",
        shortDescription: "Dark brown henna powder for healthy, glossy hair.",
        images: ["img/index-img/portfolio-img/img-9.jpg"],
        sku: "HN202509",
        category: "Henna Powder",
        tags: "dark brown henna, herbal hair color, organic",
        inStock: true,
        stockQuantity: 11,
        features: ["Deep Brown Shade", "Herbal Formula", "Natural Shine"]
    },
    10: {
        id: 10,
        name: "AL JANNAT HERBAL HENNA POWDER 200 GMS",
        price: "Rs 200",
        originalPrice: "Rs 200",
        description: "Premium 200g herbal henna powder enriched with natural ingredients for silky, healthy hair and vibrant color.",
        shortDescription: "Natural henna powder for silky, colored hair.",
        images: ["img/index-img/portfolio-img/img-10.jpg"],
        sku: "HN202510",
        category: "Hair Care",
        tags: "herbal henna powder, organic, hair care",
        inStock: true,
        stockQuantity: 11,
        features: ["Herbal Blend", "Chemical-Free", "Deep Color"]
    },
    11: {
        id: 11,
        name: "JANNAT PURE HENNA HAIR COLOR 200 GM",
        price: "Rs 200",
        originalPrice: "Rs 200",
        description: "A pure herbal henna formula that colors and conditions hair naturally, leaving it soft, strong, and radiant.",
        shortDescription: "Pure henna-based hair color and conditioner.",
        images: ["img/index-img/portfolio-img/img-11.jpg"],
        sku: "HN202511",
        category: "Hair Color",
        tags: "herbal hair color, pure henna, hair nourishment",
        inStock: true,
        stockQuantity: 11,
        features: ["Softens Hair", "Natural Color", "Chemical-Free"]
    },
    12: {
        id: 12,
        name: "AL ZOHRA DARK BROWN HENNA POWDER",
        price: "Rs 250",
        originalPrice: "Rs 250",
        description: "A natural dark brown henna powder that gives rich, lasting color with herbal nourishment for strong, shiny hair.",
        shortDescription: "Herbal dark brown henna for smooth, glossy hair.",
        images: ["img/index-img/portfolio-img/img-12.jpg"],
        sku: "HN202512",
        category: "Henna Powder",
        tags: "dark brown henna, natural color, herbal blend",
        inStock: true,
        stockQuantity: 11,
        features: ["Natural Color", "Long-Lasting", "Herbal Ingredients"]
    },
    13: {
        id: 13,
        name: "AL JANNAT HENNA SACHE 30 BOX PACK",
        price: "Rs 6500",
        originalPrice: "Rs 6500",
        description: "Large 30-box sachet pack for professionals and retailers. Each sachet contains premium quality henna for deep, natural color.",
        shortDescription: "30-box henna sachet pack for retail and salon use.",
        images: ["img/index-img/portfolio-img/img-13.jpg"],
        sku: "HN202513",
        category: "Bulk Henna Packs",
        tags: "henna sachet pack, salon henna, wholesale",
        inStock: true,
        stockQuantity: 11,
        features: ["Retail Ready", "Premium Quality", "Natural Stain"]
    },
    14: {
        id: 14,
        name: "AL JANNAT HENNA NATURAL POWDER 25 KG",
        price: "Rs 5000",
        originalPrice: "Rs 5000",
        description: "25 kg professional-grade henna powder made from pure leaves, ideal for salons, wholesalers, and mehndi production use.",
        shortDescription: "Bulk 25kg natural henna powder for professional use.",
        images: ["img/index-img/portfolio-img/img-14.jpg"],
        sku: "HN202514",
        category: "Henna Bulk Powder",
        tags: "bulk henna powder, professional henna, organic",
        inStock: true,
        stockQuantity: 11,
        features: ["Pure Organic", "Bulk Quantity", "High Pigment"]
    },
    15: {
        id: 15,
        name: "AL JANNAT HENNA BLACK SACHE 2 DOZEN CARD PACK",
        price: "Rs 400",
        originalPrice: "Rs 400",
        description: "Henna black sachet pack that provides a bold, glossy black finish. Ideal for both hair and temporary body art.",
        shortDescription: "Black henna sache pack for intense, glossy color.",
        images: ["img/index-img/portfolio-img/img-15.jpg"],
        sku: "HN202515",
        category: "Henna Sachets",
        tags: "black henna, sache pack, glossy color",
        inStock: true,
        stockQuantity: 11,
        features: ["Bold Black Color", "Smooth Texture", "Natural Formula"]
    },
    16: {
        id: 16,
        name: "AL JANNAT HERBAL BLACK 12 DOZEN PACK",
        price: "Rs 6500",
        originalPrice: "Rs 6500",
        description: "Large 12-dozen pack of herbal black henna for professional use. Gives deep, dark black tones with herbal nourishment.",
        shortDescription: "Professional 12-dozen black henna pack with natural ingredients.",
        images: ["img/index-img/portfolio-img/img-16.jpg"],
        sku: "HN202516",
        category: "Bulk Henna Packs",
        tags: "herbal black henna, bulk pack, salon use",
        inStock: true,
        stockQuantity: 11,
        features: ["Deep Black Color", "Long-Lasting", "Herbal Composition"]
    },
};


// Function to get URL parameters
function getUrlParameter(name) {
    name = name.replace(/[\[]/, '\\[').replace(/[\]]/, '\\]');
    const regex = new RegExp('[\\?&]' + name + '=([^&#]*)');
    const results = regex.exec(location.search);
    return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
}

// Function to update product details
function updateProductDetails(productId) {
    const product = products[productId];
    
    if (!product) {
        console.error('Product not found');
        return;
    }

    // Update product details dynamically
    document.querySelector('.title').textContent = product.name;
    document.querySelector('.price').textContent = product.price;
    document.querySelector('.short_overview p').textContent = product.shortDescription;

    document.querySelector('.products--meta p:nth-child(1) span:last-child').textContent = product.sku;
    document.querySelector('.products--meta p:nth-child(2) span:last-child').textContent = product.category;
    document.querySelector('.products--meta p:nth-child(3) span:last-child').textContent = product.tags;

    // Product images
    const carouselItems = document.querySelectorAll('.carousel-item');
    const carouselIndicators = document.querySelectorAll('.carousel-indicators li');
    
    product.images.forEach((image, index) => {
        if (carouselItems[index]) {
            const img = carouselItems[index].querySelector('img');
            const link = carouselItems[index].querySelector('a');
            img.src = image;
            img.alt = product.name;
            link.href = image;
        }
        if (carouselIndicators[index]) {
            carouselIndicators[index].style.backgroundImage = `url(${image})`;
        }
    });

    document.querySelector('#description .description_area p:first-child').textContent = product.description;

    const additionalInfo = document.querySelector('#addi-info .additional_info_area');
    additionalInfo.innerHTML = `
        <p>Product Highlights:<br> <span>${product.features.join(', ')}</span></p>
        <p>Usage:<br> <span>Apply evenly and let it rest as per instructions for best results.</span></p>
        <p>Delivery:<br> <span>Free delivery across Pakistan within 2-3 working days.</span></p>
        <p>Return Policy:<br> <span>7-day return for unused products in original packaging.</span></p>
    `;

    const addToCartBtn = document.querySelector('button[name="addtocart"]');
    addToCartBtn.value = product.id;

    updateStockStatus(product);
    updateBreadcrumb(product.name);
    document.title = `${product.name} - Naturally Henna Seed`;
}

// Stock Status
function updateStockStatus(product) {
    const cartArea = document.querySelector('.cart--area');
    let stockElement = document.querySelector('.stock-status');
    
    if (!stockElement) {
        stockElement = document.createElement('div');
        stockElement.className = 'stock-status mt-3';
        cartArea.appendChild(stockElement);
    }

    if (product.inStock) {
        stockElement.innerHTML = `<p class="text-success"><i class="fa fa-check"></i> In Stock (${product.stockQuantity} available)</p>`;
    } else {
        stockElement.innerHTML = `<p class="text-danger"><i class="fa fa-times"></i> Out of Stock</p>`;
        const addToCartBtn = document.querySelector('button[name="addtocart"]');
        addToCartBtn.disabled = true;
        addToCartBtn.textContent = 'Out of Stock';
        addToCartBtn.style.backgroundColor = '#ccc';
        addToCartBtn.style.borderColor = '#ccc';
    }
}

// Breadcrumb
function updateBreadcrumb(productName) {
    const breadcrumbActive = document.querySelector('.breadcrumb-item.active');
    breadcrumbActive.textContent = productName;
}

// Quantity Controls
function setupQuantityControls() {
    const qtyInput = document.getElementById('qty');
    const qtyMinus = document.querySelector('.qty-minus');
    const qtyPlus = document.querySelector('.qty-plus');

    qtyMinus.addEventListener('click', function() {
        let currentVal = parseInt(qtyInput.value);
        if (currentVal > 1) qtyInput.value = currentVal - 1;
    });

    qtyPlus.addEventListener('click', function() {
        let currentVal = parseInt(qtyInput.value);
        const max = parseInt(qtyInput.getAttribute('max'));
        if (currentVal < max) qtyInput.value = currentVal + 1;
    });
}

// Add to Cart
function setupAddToCart() {
    const addToCartForm = document.querySelector('.cart');
    addToCartForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const productId = this.querySelector('button[name="addtocart"]').value;
        const quantity = document.getElementById('qty').value;
        const product = products[productId];
        if (product && product.inStock) addToCart(productId, quantity, product);
    });
}

// Add to Cart Logic
function addToCart(productId, quantity, product) {
    const cartQuantity = document.querySelector('.cart-quantity');
    const currentCartCount = parseInt(cartQuantity.textContent.match(/\d+/)[0]) || 0;
    const newCount = currentCartCount + parseInt(quantity);
    cartQuantity.textContent = `(${newCount})`;
    showMessage(`${quantity} ${product.name} added to cart!`, 'success');
}

// Alerts
function showMessage(message, type) {
    const existingMessage = document.querySelector('.alert-message');
    if (existingMessage) existingMessage.remove();
    const messageDiv = document.createElement('div');
    messageDiv.className = `alert-message alert alert-${type} alert-dismissible fade show`;
    messageDiv.innerHTML = `
        ${message}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>`;
    document.querySelector('.single_product_desc').insertBefore(messageDiv, document.querySelector('.cart--area'));
    setTimeout(() => messageDiv.remove(), 3000);
}

// Wishlist & Compare
function setupWishlistCompare() {
    const wishlistBtn = document.querySelector('.wishlist-btn');
    const compareBtn = document.querySelector('.compare-btn');
    
    wishlistBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const productId = getUrlParameter('id');
        const product = products[productId];
        if (product) {
            this.classList.toggle('active');
            showMessage(`${product.name} ${this.classList.contains('active') ? 'added to' : 'removed from'} wishlist!`, 'info');
        }
    });
    
    compareBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const productId = getUrlParameter('id');
        const product = products[productId];
        if (product) showMessage(`${product.name} added to compare list!`, 'info');
    });
}

// Related Products
function initializeRelatedProducts() {
    const currentProductId = getUrlParameter('id');
    const relatedProductsContainer = document.querySelector('.related-products-area .row:last-child');
    relatedProductsContainer.innerHTML = '';
    const relatedProductIds = Object.keys(products)
        .filter(id => parseInt(id) !== parseInt(currentProductId))
        .sort(() => 0.5 - Math.random())
        .slice(0, 4);
    
    relatedProductIds.forEach(productId => {
        const product = products[productId];
        relatedProductsContainer.innerHTML += `
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="single-product-area mb-100">
                    <div class="product-img">
                        <a href="shop-detail.php?id=${product.id}">
                            <img src="${product.images[0]}" alt="${product.name}">
                        </a>
                        ${!product.inStock ? '<div class="product-tag sale-tag"><a href="#">Out of Stock</a></div>' : ''}
                        <div class="product-meta d-flex">
                            <a href="#" class="wishlist-btn"><i class="icon_heart_alt"></i></a>
                            <a href="cart.php" class="add-to-cart-btn">Add to cart</a>
                            <a href="#" class="compare-btn"><i class="arrow_left-right_alt"></i></a>
                        </div>
                    </div>
                    <div class="product-info mt-15 text-center">
                        <a href="shop-detail.php?id=${product.id}">
                            <p>${product.name}</p>
                        </a>
                        <h6>${product.price}</h6>
                    </div>
                </div>
            </div>`;
    });
}

// Initialize Everything
document.addEventListener('DOMContentLoaded', function() {
    const productId = getUrlParameter('id') || 1;
    if (products[productId]) {
        updateProductDetails(productId);
        setupQuantityControls();
        setupAddToCart();
        setupWishlistCompare();
        initializeRelatedProducts();
    } else {
        console.error('Product not found');
        window.location.href = 'shop.php';
    }
});

// CSS
const style = document.createElement('style');
style.textContent = `
    .stock-status { font-size: 14px; font-weight: 500; }
    .alert-message { position: fixed; top: 100px; right: 20px; z-index: 9999; min-width: 300px; }
    .wishlist-btn.active i { color: #e61d47; }
`;
document.head.appendChild(style);
</script>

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
<!-- Add this script before the closing </body> tag in both shop-detail.php and cart.php -->

    <script>
    // Enhanced Cart Management System with Multiple Product Types
    class CartManager {
        constructor() {
            this.cart = this.getCartFromStorage();
            this.productTypes = {
                'gardening': 'Gardening Tools',
                'plants': 'Plants & Seeds',
                'decor': 'Garden Decor',
                'fertilizers': 'Fertilizers & Soil'
            };
            this.updateCartDisplay();
        }

        // Get cart from localStorage
        getCartFromStorage() {
            const cart = localStorage.getItem('alazeaCart');
            return cart ? JSON.parse(cart) : [];
        }

        // Save cart to localStorage
        saveCartToStorage() {
            localStorage.setItem('alazeaCart', JSON.stringify(this.cart));
        }

        // Add item to cart
        addToCart(productId, quantity = 1, productData = null) {
            const existingItemIndex = this.cart.findIndex(item => item.id === parseInt(productId));
            
            if (existingItemIndex > -1) {
                // Update quantity if item already exists
                this.cart[existingItemIndex].quantity += parseInt(quantity);
            } else {
                // Add new item to cart
                if (productData) {
                    this.cart.push({
                        id: parseInt(productId),
                        name: productData.name,
                        price: productData.price,
                        image: productData.image,
                        quantity: parseInt(quantity),
                        type: productData.type || 'general'
                    });
                } else {
                    // Fallback if product data not provided
                    const product = this.getProductById(productId);
                    if (product) {
                        this.cart.push({
                            id: parseInt(productId),
                            name: product.name,
                            price: product.price,
                            image: product.image,
                            quantity: parseInt(quantity),
                            type: product.type || 'general'
                        });
                    }
                }
            }
            
            this.saveCartToStorage();
            this.updateCartDisplay();
            this.showMessage('Product added to cart!', 'success');
        }

        // Get product by ID (you can expand this with your actual products)
        getProductById(productId) {
            const products = {
                1: { name: "AL JANNAT BRIDAL CONE MEHNDI", price: "Rs 600", image: "img/index-img/portfolio-img/img-1.jpg", type: "gardening" },
                2: { name: "AL JANNAT NATURAL HENNA POWDER", price: "Rs 600", image: "img/index-img/portfolio-img/img-2.jpg", type: "gardening" },
                3: { name: "AL JANNAT HERBAL HAIR COLOR BROWN", price: "Rs 600", image: "img/index-img/portfolio-img/img-3.jpg", type: "plants" },
                4: { name: "AL JANNAT BRIDAL CONE MEHNDI", price: "Rs 600", image: "img/index-img/portfolio-img/img-4.jpg", type: "plants" },
                5: { name: "AL JANNAT SMALL BOX 25 GM PACK", price: "Rs 50", image: "img/index-img/portfolio-img/img-5.jpg", type: "decor" },
                6: { name: "AL JANNAT BRIDAL CONE MEHNDI", price: "Rs 600", image: "img/index-img/portfolio-img/img-6.jpg", type: "decor" },
                7: { name: "JANNAT PURE HENNA HAIR COLOR 200 GM", price: "Rs 100", image: "img/index-img/portfolio-img/img-7.jpg", type: "fertilizers" },
                8: { name: "AL JANNAT PURE HENNA HAIR COLOR 200 GM", price: "Rs 360", image: "img/index-img/portfolio-img/img-8.jpg", type: "fertilizers" },
                9: { name: "AL BUSHRA DARK BROWN HENNA POWDER", price: "Rs 360", image: "img/index-img/portfolio-img/img-9.jpg", type: "fertilizers" },
                10: { name: "AL JANNAT HERBAL HENNA POWDER 200 GMS", price: "Rs 200", image: "img/index-img/portfolio-img/img-10.jpg", type: "fertilizers" },
                11: { name: "JANNAT PURE HENNA HAIR COLOR 200 GM", price: "Rs 200", image: "img/index-img/portfolio-img/img-11.jpg", type: "fertilizers" },
                12: { name: "AL ZOHRA DARK BROWN HENNA POWDER", price: "Rs 250", image: "img/index-img/portfolio-img/img-12.jpg", type: "fertilizers" },
                13: { name: "AL JANNAT HENNA SACHE 30 BOX PACK", price: "Rs 6500", image: "img/index-img/portfolio-img/img-13.jpg", type: "fertilizers" },
                14: { name: "AL JANNAT HENNA NATURAL POWDER 25 KG", price: "Rs 5000", image: "img/index-img/portfolio-img/img-14.jpg", type: "fertilizers" },
                15: { name: "AL JANNAT HENNA BLACK SACHE 2 DOZEN CARD PACK", price: "Rs 400", image: "img/index-img/portfolio-img/img-15.jpg", type: "fertilizers" },
                16: { name: "AL JANNAT HERBAL BLACK 12 DOZEN PACK", price: "Rs 6500", image: "img/index-img/portfolio-img/img-16.jpg", type: "fertilizers" },
            };
            return products[productId];
        }

        // Remove item from cart
        removeFromCart(productId) {
            this.cart = this.cart.filter(item => item.id !== parseInt(productId));
            this.saveCartToStorage();
            this.updateCartDisplay();
            this.showMessage('Product removed from cart!', 'info');
            
            // If on cart page, re-render
            if (window.location.pathname.includes('cart.php')) {
                this.renderCartPage();
            }
        }

        // Update item quantity
        updateQuantity(productId, newQuantity) {
            const item = this.cart.find(item => item.id === parseInt(productId));
            if (item) {
                item.quantity = parseInt(newQuantity);
                if (item.quantity <= 0) {
                    this.removeFromCart(productId);
                } else {
                    this.saveCartToStorage();
                    this.updateCartDisplay();
                    if (window.location.pathname.includes('cart.php')) {
                        this.renderCartPage();
                    }
                }
            }
        }

        // Get total items in cart
        getTotalItems() {
            return this.cart.reduce((total, item) => total + item.quantity, 0);
        }

        // Get cart total
        getCartTotal() {
            return this.cart.reduce((total, item) => {
                const price = parseFloat(item.price.replace('$', ''));
                return total + (price * item.quantity);
            }, 0);
        }

        // Group cart items by type
        getCartItemsByType() {
            const itemsByType = {};
            
            this.cart.forEach(item => {
                const type = item.type || 'general';
                if (!itemsByType[type]) {
                    itemsByType[type] = [];
                }
                itemsByType[type].push(item);
            });
            
            return itemsByType;
        }

        // Update cart display in header
        updateCartDisplay() {
            const cartQuantityElements = document.querySelectorAll('.cart-quantity');
            const totalItems = this.getTotalItems();
            
            cartQuantityElements.forEach(element => {
                element.textContent = `(${totalItems})`;
            });
        }

        // Show message
        showMessage(message, type) {
            // Remove existing messages
            const existingMessage = document.querySelector('.alert-message');
            if (existingMessage) {
                existingMessage.remove();
            }
            
            const messageDiv = document.createElement('div');
            messageDiv.className = `alert-message alert alert-${type} alert-dismissible fade show`;
            messageDiv.innerHTML = `
                ${message}
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
            `;
            
            document.body.appendChild(messageDiv);
            
            // Auto remove after 3 seconds
            setTimeout(() => {
                if (messageDiv.parentElement) {
                    messageDiv.remove();
                }
            }, 3000);
        }

        // Render cart page with separate tables for each product type
        renderCartPage() {
            const cartContent = document.getElementById('cart-content');
            const subtotalElement = document.getElementById('cart-subtotal');
            const totalElement = document.getElementById('cart-total');
            
            if (!cartContent) return;
            
            // Clear existing cart content
            cartContent.innerHTML = '';
            
            if (this.cart.length === 0) {
                cartContent.innerHTML = `
                    <div class="empty-cart-message">
                        <h5>Your cart is empty</h5>
                        <a href="shop.php" class="btn alazea-btn mt-3">Continue Shopping</a>
                    </div>
                `;
                if (subtotalElement) subtotalElement.textContent = '$0.00';
                if (totalElement) totalElement.textContent = '$0.00';
                return;
            }
            
            // Group items by type
            const itemsByType = this.getCartItemsByType();
            
            // Create a section for each product type
            Object.keys(itemsByType).forEach(type => {
                const items = itemsByType[type];
                const typeName = this.productTypes[type] || type.charAt(0).toUpperCase() + type.slice(1);
                
                const section = document.createElement('div');
                section.className = 'product-type-section';
                
                // Section header
                const header = document.createElement('div');
                header.className = 'product-type-header';
                header.innerHTML = `<h3 class="product-type-title">${typeName}</h3>`;
                section.appendChild(header);
                
                // Table for this product type
                const table = document.createElement('table');
                table.className = 'table table-responsive cart-table';
                table.innerHTML = `
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="cart-items-${type}">
                    </tbody>
                `;
                section.appendChild(table);
                
                cartContent.appendChild(section);
                
                // Add items to this table
                const tbody = document.getElementById(`cart-items-${type}`);
                items.forEach(item => {
                    const price = parseFloat(item.price.replace('$', ''));
                    const total = price * item.quantity;
                    
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td class="cart_product_img d-flex align-items-center">
                            <a href="shop-detail.php?id=${item.id}"><img src="${item.image}" alt="${item.name}" style="width: 80px; height: auto;"></a>
                            <div class="ml-3">
                                <h5>${item.name}</h5>
                            </div>
                        </td>
                        <td class="price"><span>${item.price}</span></td>
                        <td class="qty">
                            <div class="quantity-controls">
                                <button class="qty-btn" onclick="cartManager.updateQuantity(${item.id}, ${item.quantity - 1})"><i class="fa fa-minus" aria-hidden="true"></i></button>
                                <input type="number" class="qty-input" value="${item.quantity}" onchange="cartManager.updateQuantity(${item.id}, this.value)">
                                <button class="qty-btn" onclick="cartManager.updateQuantity(${item.id}, ${item.quantity + 1})"><i class="fa fa-plus" aria-hidden="true"></i></button>
                            </div>
                        </td>
                        <td class="total_price"><span>$${total.toFixed(2)}</span></td>
                        <td class="action">
                            <button class="remove-btn" onclick="cartManager.removeFromCart(${item.id})"><i class="fa fa-trash"></i></button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            });
            
            // Update totals
            const subtotal = this.getCartTotal();
            if (subtotalElement) subtotalElement.textContent = `$${subtotal.toFixed(2)}`;
            if (totalElement) totalElement.textContent = `$${subtotal.toFixed(2)}`;
        }

        // Clear cart
        clearCart() {
            this.cart = [];
            this.saveCartToStorage();
            this.updateCartDisplay();
            if (window.location.pathname.includes('cart.php')) {
                this.renderCartPage();
            }
        }
    }

    // Initialize cart manager
    const cartManager = new CartManager();

    // Setup add to cart functionality for product pages
    function setupAddToCart() {
        // Product detail page add to cart
        const productAddToCartForm = document.querySelector('.single_product_desc .cart');
        if (productAddToCartForm) {
            productAddToCartForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const productId = this.querySelector('button[name="addtocart"]').value;
                const quantity = document.getElementById('qty').value;
                
                // Get product data from the page
                const productData = {
                    name: document.querySelector('.single_product_desc .title').textContent,
                    price: document.querySelector('.single_product_desc .price').textContent,
                    image: document.querySelector('.single_product_thumb img').src,
                    type: document.querySelector('.single_product_desc').getAttribute('data-product-type') || 'general'
                };
                
                cartManager.addToCart(productId, quantity, productData);
            });
        }

        // Shop page add to cart buttons
        const shopAddToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        shopAddToCartButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productElement = this.closest('.single-product-area');
                const productLink = productElement.querySelector('.product-img a');
                const productId = productLink.href.split('id=')[1];
                const productName = productElement.querySelector('.product-info p').textContent;
                const productPrice = productElement.querySelector('.product-info h6').textContent;
                const productImage = productElement.querySelector('.product-img img').src;
                const productType = productElement.getAttribute('data-product-type') || 'general';
                
                const productData = {
                    name: productName,
                    price: productPrice,
                    image: productImage,
                    type: productType
                };
                
                cartManager.addToCart(productId, 1, productData);
            });
        });
    }

    // Initialize when page loads
    document.addEventListener('DOMContentLoaded', function() {
        // Setup add to cart functionality
        setupAddToCart();
        
        // If on cart page, render it
        if (window.location.pathname.includes('cart.php')) {
            cartManager.renderCartPage();
            
            // Setup checkout button
            const checkoutBtn = document.getElementById('checkout-button');
            if (checkoutBtn) {
                checkoutBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (cartManager.getTotalItems() > 0) {
                        alert('Proceeding to checkout!');
                        // Here you would typically redirect to a checkout page
                    } else {
                        alert('Your cart is empty!');
                    }
                });
            }
            
            // Setup coupon form
            const couponForm = document.getElementById('coupon-form');
            if (couponForm) {
                couponForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    const couponCode = this.querySelector('input[name="coupon-code"]').value;
                    if (couponCode) {
                        cartManager.showMessage(`Coupon "${couponCode}" applied!`, 'success');
                    }
                });
            }
        }
        
        // Update quantity controls for product page
        const qtyMinus = document.querySelector('.qty-minus');
        const qtyPlus = document.querySelector('.qty-plus');
        const qtyInput = document.getElementById('qty');
        
        if (qtyMinus && qtyPlus && qtyInput) {
            qtyMinus.addEventListener('click', function() {
                let currentVal = parseInt(qtyInput.value);
                if (currentVal > 1) {
                    qtyInput.value = currentVal - 1;
                }
            });

            qtyPlus.addEventListener('click', function() {
                let currentVal = parseInt(qtyInput.value);
                const max = parseInt(qtyInput.getAttribute('max'));
                if (currentVal < max) {
                    qtyInput.value = currentVal + 1;
                }
            });
        }
    });

    // Make cartManager globally available
    window.cartManager = cartManager;
    </script>
</html>