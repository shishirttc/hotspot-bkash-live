<?php
session_start();
include 'config.php';

function getBkashToken($base_url, $username, $password, $app_key, $app_secret) {
    $url = "$base_url/token/grant";
    $headers = [
        "Content-Type: application/json",
        "username: $username",
        "password: $password"
    ];
    $data = [
        "app_key" => $app_key,
        "app_secret" => $app_secret
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        die("Error: " . curl_error($ch));
    }
    curl_close($ch);

    $result = json_decode($response, true);
    return isset($result['id_token']) ? $result['id_token'] : null;
}

// 1. Get Token
$token = getBkashToken($base_url, $username, $password, $app_key, $app_secret);

if (!$token) {
    die("Failed to get bKash token.");
}

// 2. Create Payment
$url = "$base_url/create";
$headers = [
    "Content-Type: application/json",
    "Authorization: $token",
    "X-APP-Key: $app_key"
];

$invoice_no = 'Inv' . rand(100000, 999999);
$amount = "100"; // Amount to charge

$data = [
    "mode" => "0011",
    "payerReference" => "01770618567",
    "callbackURL" => "$app_url/callback.php",
    "amount" => $amount,
    "currency" => "BDT",
    "intent" => "sale",
    "merchantInvoiceNumber" => $invoice_no
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    die("Error: " . curl_error($ch));
}
curl_close($ch);

$result = json_decode($response, true);

if (isset($result['bkashURL'])) {
    // Redirect user to bKash Payment Page
    header("Location: " . $result['bkashURL']);
    exit;
} else {
    echo "Payment Creation Failed: <br>";
    print_r($result);
}
?>
