<?php
$data = json_decode(file_get_contents('php://input'), true);

$product_id = $data['product_id'];
$quantity = $data['quantity'];
$payment_method = $data['payment_method'];

$conn = new mysqli('localhost', 'root', '', 'beauty_salon_db');
$stmt = $conn->prepare("INSERT INTO orders (product_id, user_id, quantity, payment_method, status) VALUES (?, ?, ?, ?, 'Pending')");
$user_id = 1; // Replace with the logged-in user's ID
$stmt->bind_param('iiis', $product_id, $user_id, $quantity, $payment_method);
$stmt->execute();

echo "Order placed successfully with Cash on Delivery!";
?>
