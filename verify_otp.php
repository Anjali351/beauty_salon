<?php
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log'); // Log errors to a file
header('Content-Type: application/json'); // Ensure JSON response format

require 'db_connect.php'; // Include database connection

error_reporting(E_ALL);
ini_set('display_errors', 0); // Do not display errors directly, log them instead

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $otp = $_POST['otp'] ?? '';

    // Validate email and OTP format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !ctype_digit($otp)) {
        echo json_encode(["error" => "Invalid input"]);
        exit; // Exit after sending response to avoid further code execution
    }

    // Get the current time
    $current_time = time();
    
    // Prepare the SQL statement to check OTP
    $stmt = $conn->prepare("SELECT otp, expiry_time FROM otp_verifications WHERE email = ? AND otp = ? LIMIT 1");
    if (!$stmt) {
        echo json_encode(["error" => "Database error: " . $conn->error]);
        exit;
    }

    // Bind parameters and execute the query
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the OTP is valid and not expired
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $expiry_time = strtotime($row['expiry_time']); // Convert expiry_time to Unix timestamp

        if ($current_time > $expiry_time) {
            echo json_encode(["error" => "OTP expired"]);
        } else {
            // Instead of doing a PHP redirect, send the redirect as part of the JSON response
            echo json_encode(["success" => "OTP verified successfully", "redirect" => "index.html"]);
        }
    } else {
        echo json_encode(["error" => "Invalid OTP"]);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["error" => "Invalid request method"]);
}
