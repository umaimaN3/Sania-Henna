<?php
include "db_connect.php"
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Sania Henna Products Terms and Conditions">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sania Henna</title>
    <link rel="stylesheet" href="style.css">
        <!-- Favicon -->
    <link rel="icon" href="img/core-img/leaf.png">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        /* Terms & Conditions Specific Styles */
        /* Terms & Conditions Section */
        .terms-section-main {
            padding: 80px 0;
            background-color: #f8f9fa;
        }
        
        .terms-content {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            padding: 50px;
            margin-bottom: 30px;
            border: 1px solid #e9ecef;
        }
        
        .terms-section {
            margin-bottom: 40px;
            padding-bottom: 30px;
            border-bottom: 1px solid #e9ecef;
        }
        
        .terms-section:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }
        
        .terms-section h2 {
            color: #70c745;
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #70c745;
            position: relative;
        }
        
        .terms-section h2:after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 60px;
            height: 2px;
            background-color: #3a8c2a;
        }
        
        .terms-section p {
            color: #555;
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 15px;
        }
        
        .terms-section p:last-child {
            margin-bottom: 0;
        }
        
        .highlight {
            background: linear-gradient(135deg, rgba(112, 199, 69, 0.08), rgba(58, 140, 42, 0.05));
            border-left: 4px solid #70c745;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
            position: relative;
            box-shadow: 0 2px 10px rgba(112, 199, 69, 0.1);
        }
        
        .highlight:before {
            content: '❗';
            position: absolute;
            left: -15px;
            top: 50%;
            transform: translateY(-50%);
            background: #70c745;
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            box-shadow: 0 2px 8px rgba(112, 199, 69, 0.3);
        }
        
        .highlight p {
            margin: 0;
            color: #2c3e50;
            font-weight: 500;
        }
        
        .highlight strong {
            color: #70c745;
            font-weight: 600;
        }
        
        /* Responsive Design for Terms Section */
        @media (max-width: 768px) {
            /* .hero-area {
                padding: 60px 0;
            }
            
            .hero-area h1 {
                font-size: 2rem;
            } */
            
            .terms-section-main {
                padding: 50px 0;
            }
            
            .terms-content {
                padding: 30px 20px;
            }
            
            .terms-section {
                margin-bottom: 30px;
                padding-bottom: 20px;
            }
            
            .terms-section h2 {
                font-size: 1.3rem;
            }
            
            .highlight {
                padding: 15px;
                margin: 20px 0;
            }
            
            .highlight:before {
                left: -12px;
                width: 24px;
                height: 24px;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 576px) {
            .hero-area {
                padding: 40px 0;
            }
            
            .hero-area h1 {
                font-size: 1.8rem;
                color: #f8f9fa;
            }
            
            .hero-area p {
                font-size: 1rem;
                color: #f8f9fa;
            }
            
            .terms-section-main {
                padding: 30px 0;
            }
            
            .terms-content {
                padding: 20px 15px;
                border-radius: 8px;
            }
            
            .terms-section h2 {
                font-size: 1.2rem;
            }
            
            .terms-section p {
                font-size: 0.95rem;
            }
            
            .highlight {
                padding: 12px;
                margin: 15px 0;
            }
        }
    </style>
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
            <h2>Terms & Conditions</h2>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="fa fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Breadcrumb Area End ##### -->
    <!-- ##### Terms Content Start ##### -->
    <section class="terms-section-main">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="terms-content">
                        <div class="terms-section">
                            <h2>1. General</h2>
                            <p>These terms and conditions apply to all purchases made through our website.</p>
                        </div>

                        <div class="terms-section">
                            <h2>2. Orders & Payments</h2>
                            <p>Customers are required to pay 70% of the total order amount in advance.</p>
                            <p>The remaining balance must be cleared before the order is shipped.</p>
                            <p>Orders will only be processed after full payment is received.</p>
                        </div>

                        <div class="terms-section">
                            <h2>3. Shipping & Delivery</h2>
                            <p>Delivery charges will be calculated at checkout and must be paid by the customer.</p>
                            <p>Estimated delivery times are provided for convenience only; delays may occur due to courier services or unforeseen circumstances.</p>
                            <div class="highlight">
                                <p><strong>Important:</strong> Sania Henna Products is not responsible for any customs duties, taxes, or additional charges imposed by local authorities.</p>
                            </div>
                        </div>

                        <div class="terms-section">
                            <h2>4. Returns & Refunds</h2>
                            <p>Returns are accepted only if the package is unopened, undamaged, and unused.</p>
                            <p>Customers are responsible for all return shipping costs, including delivery charges.</p>
                            <p>Refunds will only be issued after the returned product is received and inspected.</p>
                            <p>Refunds will be processed through the original payment method within a reasonable timeframe.</p>
                        </div>

                        <div class="terms-section">
                            <h2>5. Product Information & Use</h2>
                            <p>All products are made from natural henna and herbal blends.</p>
                            <p>Results may vary depending on individual hair type and condition.</p>
                            <div class="highlight">
                                <p><strong>Safety Notice:</strong> Customers are advised to perform a patch test before use to avoid allergic reactions.</p>
                            </div>
                            <p>Sania Henna Products is not liable for any adverse effects resulting from misuse or allergies.</p>
                        </div>

                        <div class="terms-section">
                            <h2>6. Limitation of Liability</h2>
                            <p>We are not responsible for delays, damages, or losses caused by third-party delivery services.</p>
                            <p>We shall not be liable for any indirect, incidental, or consequential damages arising from the use of our products.</p>
                        </div>

                        <div class="terms-section">
                            <h2>7. Governing Law</h2>
                            <p>These terms and conditions shall be governed by and interpreted in accordance with the laws of Pakistan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ##### Terms Content End ##### -->

                   <!-- Copywrite Text -->
                    <div class="col-12 col-md-6">
                        <div class="copywrite-text">
                            <p>&copy; <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                             Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved</a>
                             <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                             </p>
                        </div>
                    </div>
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
</html>s