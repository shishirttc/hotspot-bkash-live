<?php
session_start();
include 'config.php';

$paymentID = isset($_GET['paymentID']) ? $_GET['paymentID'] : null;
$status = isset($_GET['status']) ? $_GET['status'] : null;

if ($status != 'success' && $status != 'Completed') {
    die("Payment Failed or Cancelled. Status: $status");
}

if (!$paymentID) {
    die("Invalid Payment ID");
}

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
    curl_close($ch);

    $result = json_decode($response, true);
    return isset($result['id_token']) ? $result['id_token'] : null;
}

// 1. Get Token (New token needed for execute)
$token = getBkashToken($base_url, $username, $password, $app_key, $app_secret);

if (!$token) {
    die("Failed to get bKash token for execution.");
}

// 2. Execute Payment
$url = "$base_url/execute";
$headers = [
    "Content-Type: application/json",
    "Authorization: $token",
    "X-APP-Key: $app_key"
];

$data = [
    "paymentID" => $paymentID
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

if (isset($result['statusCode']) && $result['statusCode'] == '0000') {
    echo "<h1>Payment Successful!</h1>";
    echo "Transaction ID: " . $result['trxID'] . "<br>";
    echo "Payment ID: " . $result['paymentID'] . "<br>";
    echo "Amount: " . $result['amount'] . "<br>";
    echo "<a href='index.php'>Go Home</a>";
} else {
    echo "<h1>Payment Execution Failed</h1>";
    echo "Message: " . $result['statusMessage'];
    echo "<br><pre>";
    print_r($result);
    echo "</pre>";
}
?>
