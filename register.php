<?php
require 'vendor/autoload.php'; // For Twilio SDK
require 'db_connect.php'; // Your database connection file

use Twilio\Rest\Client;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $otp = rand(100000, 999999);

    // Insert user into the database with `is_verified` set to 0
    $stmt = $conn->prepare("INSERT INTO users (name, email, phone, password, is_verified) VALUES (?, ?, ?, ?, 0)");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);

    if ($stmt->execute()) {
        // Send OTP using Twilio
        $account_sid = 'AC7b9de17575e78862e0f490123e9507d6';
        $auth_token = 'de2678e2dca27dc0b393959ba05ec807';
        $twilio_number = '+1 985 313 9607';

        $client = new Client($account_sid, $auth_token);

        try {
            $client->messages->create(
                $phone,
                [
                    'from' => $twilio_number,
                    'body' => "Your verification code is: $otp"
                ]
            );

            // Save OTP in session for later verification
            session_start();
            $_SESSION['otp'] = $otp;
            $_SESSION['phone'] = $phone;

            echo "OTP sent successfully.";
        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Error: Could not register user.";
    }
}
?>
