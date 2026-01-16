<?php
// Error reporting off for production
error_reporting(0);
ini_set('display_errors', 0);

// Include database connection
include "db_connect.php";

// Set header for JSON response
header('Content-Type: application/json');

// Function to send WhatsApp notification - SIMPLE VERSION
function sendWhatsAppNotification($orderData, $orderId) {
    $phone = "923008378078";
    
    // SIMPLE MESSAGE - No emojis, no special formatting
    $message = "NEW ORDER RECEIVED";
    $message .= "%0A%0A"; // Two new lines
    
    // Customer Information
    $message .= "Order ID: " . $orderId . "%0A";
    $message .= "Customer: " . ($orderData['first_name'] ?? '') . " " . ($orderData['last_name'] ?? '') . "%0A";
    $message .= "Phone: " . ($orderData['phone_number'] ?? '') . "%0A";
    $message .= "Email: " . ($orderData['email'] ?? '') . "%0A";
    $message .= "Address: " . ($orderData['address'] ?? '') . ", " . ($orderData['city'] ?? '') . ", " . ($orderData['state'] ?? '') . "%0A%0A";
    
    // Order Items
    $message .= "ORDER ITEMS:%0A";
    
    $orderItems = json_decode($orderData['order_items'], true);
    
    if (!empty($orderItems) && is_array($orderItems)) {
        foreach ($orderItems as $item) {
            $productName = $item['name'] ?? 'Unknown Product';
            $itemPrice = $item['price'] ?? 'Rs 0.00';
            $itemQuantity = $item['quantity'] ?? 1;
            
            $message .= "- " . $productName . " x " . $itemQuantity . " - " . $itemPrice . "%0A";
        }
    }
    
    $message .= "%0A";
    $message .= "Total Amount: Rs " . ($orderData['total_amount'] ?? '0.00') . "%0A%0A";
    $message .= "Order Time: " . date('Y-m-d h:i A');

    // Create WhatsApp URL
    $whatsapp_url = "https://api.whatsapp.com/send/?phone=" . $phone . "&text=" . $message;
    
    return $whatsapp_url;
}

// Main order processing
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Get form data
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone_number = trim($_POST['phone_number'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $state = trim($_POST['state'] ?? '');
        $postcode = trim($_POST['postcode'] ?? '');
        $order_notes = trim($_POST['order_notes'] ?? '');
        $order_items = $_POST['order_items'] ?? '[]';
        $subtotal = $_POST['subtotal'] ?? '0.00';
        $shipping = $_POST['shipping'] ?? '0.00';
        $total_amount = $_POST['total_amount'] ?? '0.00';
        
        // Validate required fields
        if (empty($first_name) || empty($last_name) || empty($email) || empty($phone_number) || empty($address) || empty($city) || empty($state) || empty($postcode)) {
            throw new Exception('Please fill all required fields');
        }
        
        // Validate order items
        if ($order_items === '[]' || empty($order_items)) {
            throw new Exception('Your cart is empty');
        }
        
        // Generate order number
        $order_number = 'SH' . date('YmdHis') . rand(100, 999);
        
        // Prepare order data
        $orderData = [
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone_number' => $phone_number,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'postcode' => $postcode,
            'order_notes' => $order_notes,
            'order_items' => $order_items,
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total_amount' => $total_amount
        ];
        
        // Insert into database
        $stmt = $conn->prepare("INSERT INTO orders (order_number, first_name, last_name, email, phone_number, address, city, state, postcode, order_notes, order_items, subtotal, shipping, total_amount, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
        
        if (!$stmt) {
            throw new Exception('Database preparation failed: ' . $conn->error);
        }
        
        $stmt->bind_param("ssssssssssssss", 
            $order_number,
            $first_name,
            $last_name,
            $email,
            $phone_number,
            $address,
            $city,
            $state,
            $postcode,
            $order_notes,
            $order_items,
            $subtotal,
            $shipping,
            $total_amount
        );
        
        if ($stmt->execute()) {
            // Generate WhatsApp URL
            $whatsapp_url = sendWhatsAppNotification($orderData, $order_number);
            
            echo json_encode([
                'success' => true,
                'message' => 'Order placed successfully!',
                'order_id' => $order_number,
                'whatsapp_url' => $whatsapp_url
            ]);
        } else {
            throw new Exception('Failed to save order to database: ' . $stmt->error);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid request method'
    ]);
}

// Close database connection
if (isset($conn)) {
    $conn->close();
}
?>