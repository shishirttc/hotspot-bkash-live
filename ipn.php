<?php
session_start();
require 'uddoktapay_config.php';
require 'bkash_helper.php';

// Log for IPN
$log_file = __DIR__ . '/debug_log.txt';
$webhook_data = file_get_contents('php://input');
file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] bKash IPN Received: " . $webhook_data . "\n", FILE_APPEND);

$data = json_decode($webhook_data, true);

// Note: Tokenized Checkout IPN usually carries the payment status.
// However, for code delivery, we usually wait for the user to return to success.php to 'execute' the payment.
// If you want to automate delivery via IPN, you would need to execute the payment here if not already executed.

if (isset($data['paymentID']) && isset($data['transactionStatus']) && $data['transactionStatus'] === 'Completed') {
    $paymentID = $data['paymentID'];
    
    // Check if already processed
    $history_file = __DIR__ . '/old_codes.csv';
    $is_processed = false;
    if (file_exists($history_file)) {
        $lines = file($history_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            if (strpos($line, $paymentID) !== false) {
                $is_processed = true;
                break;
            }
        }
    }

    if (!$is_processed) {
        $invoice = $data['merchantInvoiceNumber'] ?? '';
        $metadata_file = __DIR__ . "/temp_pgw/{$invoice}.json";
        
        if (file_exists($metadata_file)) {
             // IPN logic can be expanded here to deliver code via SMS/Email if needed.
             file_put_contents($log_file, "[" . date('Y-m-d H:i:s') . "] IPN: Payment $paymentID for $invoice is COMPLETED. Ready for delivery.\n", FILE_APPEND);
        }
    }
}

http_response_code(200);
echo json_encode(['status' => 'success']);
?>
