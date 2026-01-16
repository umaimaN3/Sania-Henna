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

    <!-- ##### Breadcrumb Area Start ##### -->
    <div class="breadcrumb-area">
        <!-- Top Breadcrumb Area -->
        <div class="top-breadcrumb-area bg-img bg-overlay d-flex align-items-center justify-content-center" style="background-image: url(img/allpage-banner.jpg);">
            <h2>GALLERY</h2>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="fa fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">GALLERY</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Breadcrumb Area End ##### -->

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

            <div class="col-12 col-lg-3 single_portfolio_item garden design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-23.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden office-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-24.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item design office-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-25.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-26.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-27.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-28.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-29.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-3 single_portfolio_item garden">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-30.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                    </div>
                </div>
            </div>

            <!-- <div class="col-12 col-lg-6 single_portfolio_item home-design">
                <div class="portfolio-thumbnail bg-img" style="background-image: url(img/index-img/portfolio-img/img-7.jpg);"></div>
                <div class="portfolio-hover-overlay">
                    <div class="port-hover-text">
                        <h3>AL JANNAT PURE HENNA HAIR COLOR 200 GM</h3>
                    </div>
                </div>
            </div> -->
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
<!-- ##### Portfolio Area End ##### -->
<br><br><br>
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