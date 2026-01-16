<?php
include "db_connect.php";

$order_id = $_GET['order_id'] ?? '';

if (empty($order_id)) {
    header('Location: cart.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Sania Henna</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .confirmation-box {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin: 50px 0;
        }
        .success-icon {
            font-size: 4rem;
            color: #70c745;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>


    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="confirmation-box">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Order Placed Successfully!</h2>
                    <p class="lead">Thank you for your order. We have received your order and will process it shortly.</p>
                    
                    <div class="order-details mt-4">
                        <h4>Order Details</h4>
                        <p><strong>Order ID:</strong> <?php echo htmlspecialchars($order_id); ?></p>
                        <p>We have sent a confirmation email to you with all the details.</p>
                    </div>
                    
                    <div class="mt-4">
                        <a href="shop.php" class="btn alazea-btn mr-3">Continue Shopping</a>
                        <a href="index.php" class="btn btn-outline-secondary">Back to Home</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


</body>
</html>