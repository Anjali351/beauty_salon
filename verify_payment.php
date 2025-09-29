<?php
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$api = new Api('rzp_test_6YSRvlHy6dDn8k', 'jQXa98xRWyZfdLOdnS5cOFGr');
$data = json_decode(file_get_contents('php://input'), true);

$payment_id = $data['razorpay_payment_id'];
$order_id = $data['razorpay_order_id'];
$signature = $data['razorpay_signature'];
$product_id = $data['product_id'];

try {
    $attributes = [
        'razorpay_order_id' => $order_id,
        'razorpay_payment_id' => $payment_id,
        'razorpay_signature' => $signature
    ];
    $api->utility->verifyPaymentSignature($attributes);

    $conn = new mysqli('localhost', 'root', '', 'beauty_salon_db');
    $stmt = $conn->prepare("UPDATE orders SET payment_id = ?, status = 'Success' WHERE product_id = ? AND status = 'Pending'");
    $stmt->bind_param('si', $payment_id, $product_id);
    $stmt->execute();

    echo "Payment Successful!";
} catch (Exception $e) {
    echo "Payment Verification Failed: " . $e->getMessage();
}
?>
