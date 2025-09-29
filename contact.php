<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_POST['user_id']; // Get the user ID if available, else set it as NULL
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // Insert contact data into the contact table
    $sql = "INSERT INTO contact (user_id, subject, message) 
            VALUES ('$user_id', '$subject', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "Your message has been sent!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

$conn->close();
?>
