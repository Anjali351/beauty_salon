<?php
require __DIR__ . '/vendor/autoload.php';

use Twilio\Rest\Client;

$sid = 'AC7b9de17575e78862e0f490123e9507d6';
$token = 'de2678e2dca27dc0b393959ba05ec807';
$twilio = new Client($sid, $token);

$message = $twilio->messages->create(
    '+1234567890', // Destination phone number
    [
        'from' => '+1 985 313 9607',
        'body' => 'Hello from Twilio!',
    ]
);

echo "Message sent! SID: " . $message->sid;
?>
