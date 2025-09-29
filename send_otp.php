<?php
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php-error.log'); // Log errors to a file
header('Content-Type: application/json'); // Ensure JSON response format

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php'; // Ensure PHPMailer is installed via Composer
require 'db_connect.php'; // Include database connection

error_reporting(E_ALL);
ini_set('display_errors', 0); // Do not display errors directly, log them instead

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["error" => "Invalid email format"]);
        exit; // Exit after sending response to avoid further code execution
    }

    // Generate a 6-digit OTP
    $otp = rand(100000, 999999);
    $expiry_time = time() + (5 * 60); // OTP expires in 5 minutes
    $expiry_time_formatted = date('Y-m-d H:i:s', $expiry_time); // Convert to DATETIME format

    // Store OTP in the database
    $stmt = $conn->prepare("INSERT INTO otp_verifications (email, otp, expiry_time) VALUES (?, ?, ?)");
    if (!$stmt) {
        echo json_encode(["error" => "Database error: " . $conn->error]);
        exit;
    }
    $stmt->bind_param("sss", $email, $otp, $expiry_time_formatted);
    $stmt->execute();

    // Send OTP via email
    $mail = new PHPMailer(true);
    try {
        // SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // Use Gmail's SMTP server
        $mail->SMTPAuth = true;
        $mail->Username = "rjcanjali11sci807@gmail.com"; // Replace with your actual email address
        $mail->Password = "kuxsbzhzjedkpumi"; // Replace with your Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Email content
        $mail->setFrom("rjcanjali11sci807@gmail.com", "Book Your Beauty"); // Replace with your email and desired sender name
        $mail->addAddress($email);
        $mail->Subject = "Your OTP Code";
        $mail->Body = "Your OTP for verification is: $otp. This OTP is valid for 5 minutes.";

        // Send the email
        $mail->send();
        
        // Respond with a success message in JSON format
        echo json_encode(["success" => "OTP sent successfully"]);
    } catch (Exception $e) {
        // Catch email errors and respond with the error message
        echo json_encode(["error" => "Email could not be sent. Error: " . $mail->ErrorInfo]);
    }
} else {
    // Handle invalid request method
    echo json_encode(["error" => "Invalid request method"]);
}
?>
