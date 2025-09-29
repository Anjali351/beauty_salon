<?php
include 'db_connect.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Check if the email already exists
    $check_email = $conn->prepare("SELECT user_id FROM registration WHERE email = ?");
    $check_email->bind_param("s", $email);
    $check_email->execute();
    $check_email->store_result();

    if ($check_email->num_rows > 0) {
        echo "Email is already registered!";
    } else {
        // Insert the new user into the database
        $stmt = $conn->prepare("INSERT INTO registration (first_name, last_name, email, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $first_name, $last_name, $email, $password);

        if ($stmt->execute()) {
            echo "Registration successful! Please <a href='login.html'>login</a>.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>
