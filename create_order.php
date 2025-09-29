<?php
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$api = new Api('rzp_test_6YSRvlHy6dDn8k', 'jQXa98xRWyZfdLOdnS5cOFGr');
$data = json_decode(file_get_contents('php://input'), true);

$product_id = $data['product_id'];
$amount = $data['amount'];
$quantity = $data['quantity'];
$payment_method = $data['payment_method'];

// Create Razorpay order
$order = $api->order->create([
    'amount' => $amount,
    'currency' => 'INR',
    'receipt' => 'order_' . uniqid()
]);

$conn = new mysqli('localhost', 'root', '', 'beauty_salon_db');
$stmt = $conn->prepare("INSERT INTO orders (product_id, user_id, quantity, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
$user_id = 1; // Replace with the logged-in user's ID
$stmt->bind_param('iiis', $product_id, $user_id, $quantity, $payment_method);
$stmt->execute();

echo json_encode(['id' => $order['id'], 'amount' => $order['amount']]);
?>
