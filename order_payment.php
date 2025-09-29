<?php
// Include database connection
require_once 'db_connect.php'; // Adjust this path to your actual database connection file

// Check if the request is valid
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentType = $_POST['payment_type']; // 'razorpay' or 'cod'
    $productId = intval($_POST['product_id']);
    $productName = $_POST['product_name'];
    $productPrice = floatval($_POST['product_price']);
    $userId = 1; // Replace with the logged-in user ID (session or authentication-based)

    // Validate input
    if (empty($paymentType) || empty($productId) || empty($productName) || empty($productPrice)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid input data']);
        exit;
    }

    // Save the order in the database
    $sql = "INSERT INTO orders (user_id, product_id, product_name, product_price, payment_type, order_status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);

    // Default order status
    $orderStatus = $paymentType === 'razorpay' ? 'Pending Payment' : 'COD Confirmed';

    if ($stmt) {
        $stmt->bind_param('iisds', $userId, $productId, $productName, $productPrice, $paymentType);
        $result = $stmt->execute();

        if ($result) {
            if ($paymentType === 'razorpay') {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Order saved. Proceed with Razorpay payment.'
                ]);
            } else {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'COD order placed successfully!'
                ]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save order']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error']);
    }

    $stmt->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}

$conn->close();
?>
