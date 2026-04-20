<?php
// Assume these are coming from a database result
$orderData = [
    'phone' => $dbResult['phone'], // Updated to use 'phone'
    'shipping_fee' => $dbResult['shipping_fee'] ?? 0, // Handle missing shipping_fee
];

// Rest of the order processing code
?>