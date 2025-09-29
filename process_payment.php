<?php
require('razorpay-php/Razorpay.php');
require_once 'db_connect.php';

use Razorpay\Api\Api;

$api = new Api('rzp_test_6YSRvlHy6dDn8k', 'jQXa98xRWyZfdLOdnS5cOFGr');

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
    exit;
}

$product_id = $data['product_id'];
$user_name = $data['user_name'];
$email = $data['email'];
$address = $data['address'];
$quantity = $data['quantity'];
$product_price = $data['product_price'];
$total_amount = $product_price * $quantity * 100; // Convert to paisa

// Create Razorpay Order
$order = $api->order->create([
    'amount' => $total_amount,
    'currency' => 'INR',
    'receipt' => 'order_' . uniqid()
]);

$order_id = $order['id'];

// Save order to the database
$stmt = $conn->prepare("INSERT INTO orders 
    (user_id, user_name, email, address, product_id, product_name, product_price, quantity, payment_method, razorpay_order_id, order_status) 
    VALUES (?, ?, ?, ?, ?, '', ?, ?, 'razorpay', ?, 'Pending Payment')");

$user_id = 1; // Replace with session user ID

$stmt->bind_param('isssidds', $user_id, $user_name, $email, $address, $product_id, $product_price, $quantity, $order_id);
$result = $stmt->execute();

if ($result) {
    echo json_encode(['status' => 'success', 'id' => $order_id, 'amount' => $total_amount, 'order_id' => $conn->insert_id]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Order creation failed']);
}

$stmt->close();
$conn->close();
?>
