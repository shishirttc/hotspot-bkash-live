<?php
session_start();
require 'uddoktapay_config.php';
require 'bkash_helper.php';

// Log file
$debug_log = __DIR__ . '/debug_log.txt';

if (!isset($_GET['paymentID']) || !isset($_GET['status'])) {
    header("Location: index.php?error=Invalid access");
    exit;
}

$paymentID = $_GET['paymentID'];
$status = $_GET['status'];

if ($status !== 'success') {
    header("Location: index.php?error=Payment " . ucfirst($status));
    exit;
}

// History fetch function
function getHistoryForMobile($mobile) {
    $history = [];
    $history_file = __DIR__ . '/old_codes.csv';
    if (file_exists($history_file)) {
        $lines = file($history_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $entry) {
            $data = str_getcsv($entry);
            if (isset($data[0]) && trim($data[0]) == trim($mobile)) {
                $pkg = getPackageDetails($data[1] ?? '');
                $history[] = [
                    'package_name' => $pkg['name'],
                    'code' => $data[2] ?? 'N/A',
                    'time' => $data[3] ?? ''
                ];
            }
        }
    }
    return array_reverse($history);
}

// Check if this paymentID was already processed
function checkExistingPayment($paymentID) {
    $history_file = __DIR__ . '/old_codes.csv';
    if (!file_exists($history_file)) return false;
    
    $lines = file($history_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $data = str_getcsv($line);
        if (isset($data[4]) && trim($data[4]) === $paymentID) {
            return [
                'code' => $data[2],
                'package_id' => $data[1],
                'mobile' => $data[0]
            ];
        }
    }
    return false;
}

$existing_data = checkExistingPayment($paymentID);

if ($existing_data) {
    $code = $existing_data['code'];
    $package_id = $existing_data['package_id'];
    $mobile = $existing_data['mobile'];
    $pkg_details = getPackageDetails($package_id);
    $package_name = $pkg_details['name'];
    $price = $pkg_details['price'];
    $history = getHistoryForMobile($mobile);
    showSuccessPage($code, $package_name, $price, $history);
    exit;
}

$bkash = new BkashHelper();
$token = $bkash->grant_token();

if (!$token) {
    die("Error: Token generation failed. Please contact admin.");
}

// Execute Payment
$result_data = $bkash->execute_payment($token, $paymentID);

// Verify payment status
$trxStatus = $result_data['transactionStatus'] ?? '';
if ($trxStatus !== 'Completed') {
    $error = $result_data['statusMessage'] ?? 'Payment not completed';
    header("Location: index.php?error=" . urlencode($error));
    exit;
}

// Get metadata (Invoice number)
$invoice = $result_data['merchantInvoiceNumber'] ?? ($_SESSION['invoice'] ?? '');
$metadata_file = __DIR__ . "/temp_pgw/{$invoice}.json";
$metadata = [];

if (file_exists($metadata_file)) {
    $metadata = json_decode(file_get_contents($metadata_file), true);
    unlink($metadata_file);
}

$package_id = $metadata['package'] ?? ($_SESSION['package'] ?? '');
$mobile = $metadata['mobile'] ?? ($_SESSION['mobile'] ?? '');
$price = $result_data['amount'] ?? ($metadata['price'] ?? ($_SESSION['price'] ?? '0'));

if (!$package_id || !$mobile) {
    file_put_contents($debug_log, "[" . date('Y-m-d H:i:s') . "] CRITICAL: Payment $paymentID completed but metadata missing for invoice $invoice\n", FILE_APPEND);
    die("Critical Error: Payment successful but package details lost. Please contact support with Payment ID: $paymentID");
}

// Fetch voucher code from CSV
function getStoredCode($package_id) {
    $csv_file = __DIR__ . '/codes/' . $package_id . '.csv';
    if (!file_exists($csv_file)) return false;
    
    $lines = file($csv_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if (empty($lines)) return false;
    
    $code = trim(array_shift($lines));
    file_put_contents($csv_file, implode(PHP_EOL, $lines) . (empty($lines) ? "" : PHP_EOL));
    
    return $code;
}

$package_details = getPackageDetails($package_id);
$package_name = $package_details['name'];
$code = getStoredCode($package_id);

if (!$code) {
    $code = "NO_CODE_AVAILABLE"; 
    file_put_contents($debug_log, "[" . date('Y-m-d H:i:s') . "] Error: No codes left in $package_id.csv for payment $paymentID\n", FILE_APPEND);
}

// Save to history
$history_entry = "$mobile,$package_id,$code," . date('Y-m-d H:i:s') . ",$paymentID\n";
file_put_contents(__DIR__ . '/old_codes.csv', $history_entry, FILE_APPEND);

$history = getHistoryForMobile($mobile);

function showSuccessPage($code, $package_name, $price, $history) {
    $login_url = "http://shishir.wifi/login?username=" . urlencode($code) . "&password=" . urlencode($code);
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="image/favicon.png">
  <title>✅ পেমেন্ট সফল হয়েছে!</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;700&family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary: #6366f1;
      --secondary: #a855f7;
      --accent: #ec4899;
      --success-green: #16a34a;
      --copy-yellow: #f59e0b;
    }
    body {
      font-family: 'Poppins', 'Noto Sans Bengali', sans-serif;
      background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
      color: #1e293b;
    }
    .main-card {
      background: rgba(255, 255, 255, 0.98);
      backdrop-filter: blur(15px);
      border-radius: 2rem;
      box-shadow: 0 40px 100px -20px rgba(0, 0, 0, 0.4);
      padding: 2.5rem 1.5rem;
      max-width: 500px;
      width: 100%;
      text-align: center;
      border: 1px solid rgba(255, 255, 255, 0.5);
    }
    .success-icon-wrapper {
      width: 80px;
      height: 80px;
      background: #dcfce7;
      color: var(--success-green);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 3.5rem;
      margin: 0 auto 1.2rem;
      box-shadow: 0 10px 20px rgba(22, 163, 74, 0.2);
    }
    .code-display {
      background: #f1f5f9;
      border: 3px dashed var(--primary);
      border-radius: 1.2rem;
      padding: 1.5rem;
      margin: 1.5rem 0;
    }
    .code-value {
      font-size: 2.2rem;
      font-weight: 800;
      color: #1e293b;
      letter-spacing: 2px;
    }
    .btn-group-row {
      display: flex;
      gap: 0.8rem;
      margin-bottom: 1.5rem;
    }
    .btn-action {
      flex: 1;
      border: none;
      padding: 1rem 0.5rem;
      border-radius: 1rem;
      font-weight: 800;
      font-size: 1rem;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      color: white;
      text-decoration: none;
    }
    .btn-connect { background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%); }
    .btn-copy { background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); }
    
    .btn-action:hover {
      transform: translateY(-3px);
      filter: brightness(1.1);
      color: white;
    }
    .purchase-details {
      background: #fef2f2;
      border-radius: 0.8rem;
      padding: 0.8rem;
      margin-bottom: 1.5rem;
      border-left: 5px solid var(--accent);
      font-weight: 600;
      font-size: 0.9rem;
    }
    .history-section {
      margin-top: 2rem;
      text-align: left;
    }
    .history-item {
      background: #f8fafc;
      border: 1px solid #e2e8f0;
      border-radius: 1rem;
      padding: 0.8rem 1rem;
      margin-bottom: 0.6rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .history-info { flex: 1; }
    .history-code { font-weight: 800; color: var(--primary); font-family: monospace; font-size: 1rem; }
    .history-time { font-size: 0.75rem; color: #64748b; font-weight: 600; text-align: right; }
    
    @media (max-width: 450px) {
      .btn-group-row { flex-direction: column; }
    }
  </style>
</head>
<body>
  <div class="main-card">
    <div class="success-icon-wrapper">
      <i class="bi bi-patch-check-fill"></i>
    </div>
    <h3 class="fw-bold mb-1">পেমেন্ট সফল!</h3>
    <p class="text-muted small">আপনার ভাউচার কোডটি নিচে দেওয়া হলো</p>

    <div class="purchase-details text-start d-flex justify-content-center align-items-center">
      <span><?= htmlspecialchars($package_name) ?></span>
      <span class="text-danger">-৳<?= htmlspecialchars($price) ?></span>
    </div>

    <div class="code-display">
      <div class="code-value" id="voucherCode"><?= htmlspecialchars($code) ?></div>
    </div>

    <div class="btn-group-row">
      <button class="btn-action btn-copy" onclick="copyVoucher()">
        <i class="bi bi-files"></i> কপি কোড
      </button>
      <a href="<?= $login_url ?>" class="btn-action btn-connect">
        <i class="bi bi-wifi"></i> কানেক্ট করুন
      </a>
    </div>
    
    <a href="index.php" class="btn btn-outline-secondary w-100 rounded-pill py-2 fw-bold btn-sm">
      হোম পেজে ফিরে যান
    </a>

    <?php if (!empty($history)): ?>
    <div class="history-section">
      <div class="text-muted fw-bold small mb-2"><i class="bi bi-clock-history"></i> সাম্প্রতিক ক্রয়সমূহ</div>
      <?php foreach (array_slice($history, 0, 3) as $item): ?>
      <div class="history-item">
        <div class="history-info">
          <div class="fw-bold small" style="color: #475569;"><?= htmlspecialchars($item['package_name']) ?></div>
          <div class="history-code"><?= htmlspecialchars($item['code']) ?></div>
        </div>
        <div class="history-time">
          <div><i class="bi bi-calendar3"></i> <?= date('d M, Y', strtotime($item['time'])) ?></div>
          <div><i class="bi bi-clock"></i> <?= date('h:i A', strtotime($item['time'])) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>

  <script>
    function copyVoucher() {
      const code = document.getElementById('voucherCode').innerText;
      navigator.clipboard.writeText(code).then(() => {
        const btn = event.currentTarget;
        const originalContent = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2"></i> কপিড!';
        btn.style.background = '#059669';
        setTimeout(() => {
          btn.innerHTML = originalContent;
          btn.style.background = '';
        }, 2000);
      });
    }
  </script>
</body>
</html>
<?php
}
showSuccessPage($code, $package_name, $price, $history);
?>
