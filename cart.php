<?php
include "db_connect.php";
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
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

    <!-- Bootstrap CSS for form styling -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    
    <style>
        /* Custom styles for cart functionality */
        .cart-table img {
            max-width: 80px;
            height: auto;
        }
        
        .quantity {
            display: flex;
            align-items: center;
        }
        
        .qty-minus, .qty-plus {
            cursor: pointer;
            padding: 5px 10px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }
        
        .qty-text {
            width: 50px;
            text-align: center;
            border: 1px solid #dee2e6;
            padding: 5px;
            margin: 0 5px;
        }
        
        .alert-message {
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        }
        
        .checkout-content {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
        }
        
        .single-products, .subtotal, .shipping, .order-total {
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .order-total {
            border-bottom: none;
            font-weight: bold;
            font-size: 1.2em;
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
            <h2>Cart</h2>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="fa fa-home"></i> Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Cart</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
    <!-- ##### Breadcrumb Area End ##### -->
<!-- ##### Cart Area Start ##### -->
<div class="cart-area section-padding-0-100 clearfix">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="cart-table clearfix">
                    <table class="table table-responsive cart-table">
                        <thead>
                            <tr>
                                <th>Products</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>TOTAL</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Cart items will be dynamically inserted here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
<!-- ##### Checkout Area Start ##### -->
<div class="checkout_area mb-100">
    <div class="container">
        <div class="row justify-content-between">
            <div class="col-12 col-lg-7">
                <div class="checkout_details_area clearfix">
                    <h5>Billing Details</h5>
                    <form id="orderForm" method="post">
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="first_name">First Name *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="last_name">Last Name *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" required>
                            </div>
                            <div class="col-12 mb-4">
                                <label for="email">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="col-12 mb-4">
                                <label for="phone_number">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone_number" name="phone_number" required>
                            </div>
                            <div class="col-12 mb-4">
                                <label for="address">Address *</label>
                                <input type="text" class="form-control" id="address" name="address" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="city">Town/City *</label>
                                <input type="text" class="form-control" id="city" name="city" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="state">State/Province *</label>
                                <input type="text" class="form-control" id="state" name="state" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="postcode">Postcode/Zip *</label>
                                <input type="text" class="form-control" id="postcode" name="postcode" required>
                            </div>
                            <div class="col-md-12 mb-4">
                                <label for="order_notes">Order Notes</label>
                                <textarea class="form-control" id="order_notes" name="order_notes" cols="30" rows="3" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-12 col-lg-4">
                <div class="checkout-content">
                    <h5 class="title--">Your Order</h5>
                    <div class="products">
                        <div class="products-data">
                            <!-- Products will be dynamically inserted here -->
                        </div>
                    </div>
                    <div class="subtotal d-flex justify-content-between align-items-center">
                        <h5>Subtotal</h5>
                        <h5 id="order-subtotal">Rs 0.00</h5>
                    </div>
                    <div class="shipping d-flex justify-content-between align-items-center">
                        <h5>Delivery</h5>
                        <h5>Applied As Per Order</h5>
                    </div>
                    <div class="order-total d-flex justify-content-between align-items-center">
                        <h5>Order Total</h5>
                        <h5 id="order-total">Rs 0.00</h5>
                    </div>
                    <div class="checkout-btn mt-30">
                        <button type="button" class="btn alazea-btn w-100" id="placeOrderBtn">Place Order</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ##### Checkout Area End ##### -->

                   <!-- Copywrite Text -->
                    <div class="col-12 col-md-6">
                        <div class="copywrite-text">
                            <p>&copy; <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                             Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved</a>
                             <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                             </p>
                        </div>
                    </div>

<!-- Cart Management System -->
<script>
// Cart Management System
class CartManager {
    constructor() {
        this.cart = this.getCartFromStorage();
        this.updateCartDisplay();
        
        // Initialize when page loads
        this.initializePage();
    }

    // Initialize page based on current page
    initializePage() {
        if (window.location.pathname.includes('cart.php')) {
            this.renderCartPage();
            this.setupOrderForm();
        }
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
            this.cart[existingItemIndex].quantity += parseInt(quantity);
        } else {
            if (productData) {
                this.cart.push({
                    id: parseInt(productId),
                    name: productData.name,
                    price: productData.price,
                    image: productData.image,
                    quantity: parseInt(quantity)
                });
            }
        }
        
        this.saveCartToStorage();
        this.updateCartDisplay();
        this.showMessage('Product added to cart!', 'success');
    }

    // Remove item from cart
    removeFromCart(productId) {
        this.cart = this.cart.filter(item => item.id !== parseInt(productId));
        this.saveCartToStorage();
        this.updateCartDisplay();
        this.showMessage('Product removed from cart!', 'info');
        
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
            // Extract numeric value from price string (remove 'Rs ' and convert to number)
            const price = parseFloat(item.price.replace('Rs ', ''));
            return total + (price * item.quantity);
        }, 0);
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
        const existingMessage = document.querySelector('.alert-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        const messageDiv = document.createElement('div');
        messageDiv.className = `alert-message alert alert-${type} alert-dismissible fade show`;
        messageDiv.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        `;
        messageDiv.innerHTML = `
            ${message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;
        
        document.body.appendChild(messageDiv);
        
        setTimeout(() => {
            if (messageDiv.parentElement) {
                messageDiv.remove();
            }
        }, 3000);
    }

    // Render cart page
    renderCartPage() {
        const cartTableBody = document.querySelector('.cart-table tbody');
        
        if (!cartTableBody) return;
        
        cartTableBody.innerHTML = '';
        
        if (this.cart.length === 0) {
            cartTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <h5>Your cart is empty</h5>
                        <a href="shop.php" class="btn alazea-btn mt-3">Continue Shopping</a>
                    </td>
                </tr>
            `;
            
            this.updateOrderSummary();
            return;
        }
        
        this.cart.forEach(item => {
            // Extract numeric value from price string (remove 'Rs ' and convert to number)
            const price = parseFloat(item.price.replace('Rs ', ''));
            const total = price * item.quantity;
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td class="cart_product_img">
                    <a href="shop-detail.php?id=${item.id}"><img src="${item.image}" alt="${item.name}" style="width: 100px; height: auto;"></a>
                    <h5>${item.name}</h5>
                </td>
                <td class="qty">
                    <div class="quantity">
                        <span class="qty-minus" onclick="cartManager.updateQuantity(${item.id}, ${item.quantity - 1})"><i class="fa fa-minus" aria-hidden="true"></i></span>
                        <input type="number" class="qty-text" id="qty-${item.id}" step="1" min="1" max="99" name="quantity" value="${item.quantity}" onchange="cartManager.updateQuantity(${item.id}, this.value)">
                        <span class="qty-plus" onclick="cartManager.updateQuantity(${item.id}, ${item.quantity + 1})"><i class="fa fa-plus" aria-hidden="true"></i></span>
                    </div>
                </td>
                <td class="price"><span>${item.price}</span></td>
                <td class="total_price"><span>Rs ${total.toFixed(2)}</span></td>
                <td class="action"><a href="#" onclick="cartManager.removeFromCart(${item.id}); return false;"><i class="fa fa-times"></i></a></td>
            `;
            cartTableBody.appendChild(row);
        });
        
        this.updateOrderSummary();
    }

    // Update order summary section
    updateOrderSummary() {
        const productsDataElement = document.querySelector('.products-data');
        const subtotalElement = document.getElementById('order-subtotal');
        const totalElement = document.getElementById('order-total');
        
        if (!productsDataElement || !subtotalElement || !totalElement) return;
        
        const subtotal = this.getCartTotal();
        const shipping = 0.00;
        const total = subtotal + shipping;
        
        let productsHtml = '<h5>Products:</h5>';
        
        if (this.cart.length === 0) {
            productsHtml += '<p class="text-center text-muted">No products in cart</p>';
        } else {
            this.cart.forEach(item => {
                // Extract numeric value from price string (remove 'Rs ' and convert to number)
                const price = parseFloat(item.price.replace('Rs ', ''));
                const itemTotal = price * item.quantity;
                productsHtml += `
                    <div class="single-products d-flex justify-content-between align-items-center">
                        <p>${item.name} x ${item.quantity}</p>
                        <h5>Rs ${itemTotal.toFixed(2)}</h5>
                    </div>
                `;
            });
        }
        
        productsDataElement.innerHTML = productsHtml;
        subtotalElement.textContent = `Rs ${subtotal.toFixed(2)}`;
        totalElement.textContent = `Rs ${total.toFixed(2)}`;
    }

// Get order data for submission - FIXED VERSION
getOrderData(formData) {
    // Debug: Check cart contents
    console.log("Cart Contents:", this.cart);
    
    // Check if cart is empty
    if (this.cart.length === 0) {
        console.error("Cart is empty!");
        return null;
    }
    
    // Clean cart data before stringifying
    const cleanCart = this.cart.map(item => {
        return {
            id: item.id,
            name: item.name ? item.name.replace(/"/g, "'") : 'Unknown Product', // Replace double quotes
            price: item.price ? item.price.replace(/"/g, "'") : 'Rs 0.00',
            image: item.image ? item.image.replace(/"/g, "'") : '',
            quantity: item.quantity || 1
        };
    });
    
    const orderItems = JSON.stringify(cleanCart);
    
    // Debug: Check order items
    console.log("Order Items JSON:", orderItems);
    
    // Get form values directly to ensure we have data
    const first_name = document.getElementById('first_name')?.value || '';
    const last_name = document.getElementById('last_name')?.value || '';
    const email = document.getElementById('email')?.value || '';
    const phone_number = document.getElementById('phone_number')?.value || '';
    const address = document.getElementById('address')?.value || '';
    const city = document.getElementById('city')?.value || '';
    const state = document.getElementById('state')?.value || '';
    const postcode = document.getElementById('postcode')?.value || '';
    const order_notes = document.getElementById('order_notes')?.value || '';
    
    const orderData = {
        first_name: first_name,
        last_name: last_name,
        email: email,
        phone_number: phone_number,
        address: address,
        city: city,
        state: state,
        postcode: postcode,
        order_notes: order_notes,
        order_items: orderItems,
        subtotal: this.getCartTotal().toFixed(2),
        shipping: '0.00',
        total_amount: (this.getCartTotal() + 0).toFixed(2)
    };
    
    // Debug: Check final order data
    console.log("Final Order Data:", orderData);
    
    return orderData;
}
// Process order function - JavaScript WhatsApp
async processOrder(orderData) {
    try {
        const response = await fetch('process_order.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams(orderData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            // JavaScript se directly WhatsApp message banayein
            this.sendWhatsAppDirectly(orderData, result.order_id);
            
            return result;
        } else {
            throw new Error(result.message);
        }
    } catch (error) {
        console.error('Order processing error:', error);
        throw new Error('Network error: ' + error.message);
    }
}

// JavaScript se directly WhatsApp message
sendWhatsAppDirectly(orderData, orderId) {
    const phone = "923008378078";
    
    let message = "NEW ORDER RECEIVED\n\n";
    
    // Customer Information
    message += "Order ID: " + orderId + "\n";
    message += "Customer: " + orderData.first_name + " " + orderData.last_name + "\n";
    message += "Phone: " + orderData.phone_number + "\n";
    message += "Email: " + orderData.email + "\n";
    message += "Address: " + orderData.address + ", " + orderData.city + ", " + orderData.state + "\n\n";
    
    // Order Items
    message += "ORDER ITEMS:\n";
    
    const orderItems = JSON.parse(orderData.order_items);
    orderItems.forEach(item => {
        message += "- " + item.name + " x " + item.quantity + " - " + item.price + "\n";
    });
    
    message += "\n";
    message += "Total Amount: Rs " + orderData.total_amount + "\n\n";
    message += "Order Time: " + new Date().toLocaleString();
    
    // Encode message for URL
    const encodedMessage = encodeURIComponent(message);
    const whatsappUrl = "https://api.whatsapp.com/send/?phone=" + phone + "&text=" + encodedMessage;
    
    // Open WhatsApp
    setTimeout(() => {
        window.open(whatsappUrl, '_blank');
    }, 1000);
    
    this.showMessage('Order placed! WhatsApp opening...', 'success');
}
    // Setup order form
    setupOrderForm() {
        const placeOrderBtn = document.getElementById('placeOrderBtn');
        
        if (placeOrderBtn) {
            placeOrderBtn.addEventListener('click', async (e) => {
                e.preventDefault();
                
                // Validate form
                if (!this.validateOrderForm()) {
                    this.showMessage('Please fill all required fields correctly!', 'warning');
                    return;
                }
                
                // Validate cart
                if (this.getTotalItems() === 0) {
                    this.showMessage('Your cart is empty!', 'warning');
                    return;
                }
                
                // Get form data directly from form
                const form = document.getElementById('orderForm');
                if (!form) {
                    this.showMessage('Order form not found!', 'danger');
                    return;
                }
                
                const formData = new FormData(form);
                const orderData = this.getOrderData(formData);
                
                if (!orderData) {
                    this.showMessage('Failed to get order data!', 'danger');
                    return;
                }
                
                // Show loading
                const originalText = placeOrderBtn.innerHTML;
                placeOrderBtn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
                placeOrderBtn.disabled = true;
                
                try {
                    const result = await this.processOrder(orderData);
                    
                    if (result.success) {
                        this.showMessage('Order placed successfully! WhatsApp opened for notification.', 'success');
                        this.clearCart();
                        
                        // Redirect to confirmation page
                        setTimeout(() => {
                            window.location.href = `order_confirmation.php?order_id=${result.order_id}`;
                        }, 3000);
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    this.showMessage('Error: ' + error.message, 'danger');
                    
                    // Reset button
                    placeOrderBtn.innerHTML = originalText;
                    placeOrderBtn.disabled = false;
                }
            });
        }
    }

    // Form validation
    validateOrderForm() {
        const requiredFields = [
            'first_name', 'last_name', 'email', 'phone_number', 
            'address', 'city', 'state', 'postcode'
        ];
        
        for (let field of requiredFields) {
            const input = document.getElementById(field);
            if (!input || !input.value.trim()) {
                input.focus();
                return false;
            }
        }
        
        // Email validation
        const email = document.getElementById('email').value;
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            document.getElementById('email').focus();
            return false;
        }
        
        return true;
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

// Make cartManager globally available
window.cartManager = cartManager;
</script>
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