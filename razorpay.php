<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            padding: 20px;
        }

        .container {
            background: white;
            padding: 20px;
            margin: 50px auto;
            width: 50%;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #333;
        }

        #payment-result {
            margin-top: 20px;
        }

        .success {
            color: green;
            font-weight: bold;
        }

        .error {
            color: red;
            font-weight: bold;
        }

        button {
            padding: 10px 20px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 20px;
        }

        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Payment Confirmation</h2>
    <div id="payment-result">
        <?php
        // Include Composer's autoloader
        require 'vendor/autoload.php';

        // Use Razorpay API classes
        use Razorpay\Api\Api;

        // Include database connection
        require 'db_connect.php';

        if (isset($_POST['razorpay_payment_id'])) {
            $user_id = 1;
            $client_name = $_POST['client_name'];
            $email = $_POST['email'];
            $service_type = $_POST['service_type'];
            $booking_date = $_POST['appointment_date'];
            $time_slot = $_POST['appointment_time'];
            $price = $_POST['price'];
            $discounted_price = $_POST['discounted_price'];
            $discount_percent = $_POST['discount_percent'];
            $razorpay_payment_id = $_POST['razorpay_payment_id'];

            $api = new Api('rzp_test_6YSRvlHy6dDn8k', 'jQXa98xRWyZfdLOdnS5cOFGr');

            try {
                $payment = $api->payment->fetch($razorpay_payment_id);

                if ($payment->status == 'captured') {
                    $status = 'confirmed';

                    $stmt = $conn->prepare("
                        INSERT INTO bookings (
                            user_id, client_name, email, service_type, 
                            booking_date, time_slot, price, discounted_price, 
                            discount_percent, razorpay_payment_id, payment_status
                        ) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                    ");

                    $stmt->bind_param(
                        "isssssddsss",
                        $user_id, $client_name, $email, $service_type,
                        $booking_date, $time_slot, $price, $discounted_price,
                        $discount_percent, $razorpay_payment_id, $status
                    );

                    if ($stmt->execute()) {
                        echo "<p class='success'>✅ Booking confirmed and payment recorded!</p>";
                    } else {
                        echo "<p class='error'>❌ Failed to record booking.</p>";
                    }

                    $stmt->close();
                } elseif ($payment->status == 'authorized') {
                    try {
                        $payment->capture(array('amount' => $payment->amount));
                        $status = 'confirmed';

                        $stmt = $conn->prepare("
                            INSERT INTO bookings (
                                user_id, client_name, email, service_type, 
                                booking_date, time_slot, price, discounted_price, 
                                discount_percent, razorpay_payment_id, payment_status
                            ) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ");

                        $stmt->bind_param(
                            "isssssddsss",
                            $user_id, $client_name, $email, $service_type,
                            $booking_date, $time_slot, $price, $discounted_price,
                            $discount_percent, $razorpay_payment_id, $status
                        );

                        if ($stmt->execute()) {
                            echo "<p class='success'>✅ Payment captured successfully, booking confirmed!</p>";
                        } else {
                            echo "<p class='error'>❌ Failed to record booking.</p>";
                        }

                        $stmt->close();
                    } catch (Exception $e) {
                        echo "<p class='error'>❌ Failed to capture payment: " . $e->getMessage() . "</p>";
                    }
                } else {
                    echo "<p class='error'>❌ Payment not captured.</p>";
                }
            } catch (Exception $e) {
                echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
            }
        } else {
            echo "<p class='error'>❌ Payment ID is missing.</p>";
        }

        $conn->close();
        ?>
    </div>

    <button onclick="window.location.href='index.html'">Back to Home</button>
</div>

</body>
</html>