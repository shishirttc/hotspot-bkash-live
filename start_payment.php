<?php
session_start();
require 'uddoktapay_config.php';
require 'bkash_helper.php';

$mobile = $_POST['mobile'] ?? '';
$package = $_POST['package'] ?? '';
$price = $_POST['price'] ?? '';

if (!preg_match('/^01[3-9][0-9]{8}$/', $mobile)) {
    header("Location: index.php?error=Invalid mobile number");
    exit;
}

// Check code availability before payment
if (!isCodeAvailable($package)) {
    header("Location: index.php?error=Package out of stock");
    exit;
}

// Sequential Invoice Number Generation
$counter_file = __DIR__ . '/invoice_counter.txt';
if (!file_exists($counter_file)) {
    file_put_contents($counter_file, '0');
}
// Read last number and increment
$last_count = (int)file_get_contents($counter_file);
$current_count = $last_count + 1;
file_put_contents($counter_file, $current_count);

// Format: Shishir01, Shishir02...
$invoice = 'Shishir' . str_pad($current_count, 2, '0', STR_PAD_LEFT);

$_SESSION['mobile'] = $mobile;
$_SESSION['package'] = $package;
$_SESSION['price'] = $price;
$_SESSION['invoice'] = $invoice;

// Save metadata to temp file
$metadata = [
    'mobile' => $mobile,
    'package' => $package,
    'price' => $price,
    'time' => time()
];
file_put_contents(__DIR__ . "/temp_pgw/{$invoice}.json", json_encode($metadata));

$bkash = new BkashHelper();
$token = $bkash->grant_token();

if (!$token) {
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Payment Error</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body { background: #f8fafc; display: flex; align-items: center; justify-content: center; height: 100vh; font-family: 'Poppins', sans-serif; }
            .error-card { background: white; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); max-width: 450px; text-align: center; }
            .btn-home { background: #6366f1; color: white; border-radius: 50px; padding: 0.8rem 2rem; border: none; font-weight: 600; text-decoration: none; display: inline-block; margin-top: 1.5rem; }
        </style>
    </head>
    <body>
        <div class="error-card">
            <h1 class="display-4 text-danger">⚠️</h1>
            <h2 class="mb-3">Payment Initialization Failed</h2>
            <p class="text-muted">bKash service is currently unavailable or credentials are invalid. Please try again later.</p>
            <a href="index.php" class="btn-home">Back to Home</a>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$callback_url = $config['base_url'] . '/success.php';
$response = $bkash->create_payment($token, $price, $invoice, $callback_url, $invoice);

if (isset($response['statusCode']) && $response['statusCode'] === '0000' && isset($response['bkashURL'])) {
    header('Location: ' . $response['bkashURL']);
    exit;
} else {
    $error_msg = $response['statusMessage'] ?? 'Failed to create bKash payment';
    header("Location: index.php?error=" . urlencode($error_msg));
    exit;
}
