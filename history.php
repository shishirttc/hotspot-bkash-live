<?php
require_once 'uddoktapay_config.php';
$history = [];
$mobile = '';
$error_message = null;

// Handle Delete Request
if (isset($_POST['delete_index']) && isset($_POST['mobile_ref'])) {
    $delete_index = (int)$_POST['delete_index'];
    $mobile_ref = trim($_POST['mobile_ref']);
    
    if (file_exists("old_codes.csv")) {
        $lines = file("old_codes.csv", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $new_lines = [];
        $current_mobile_count = 0;
        
        // We need to find the global index of the item that matches the mobile and the relative index
        // The $history array is sorted by time, so we need to be careful.
        // Let's re-read and match exactly.
        
        // First, get the items for this mobile to identify the exact line to delete
        $mobile_items = [];
        foreach ($lines as $idx => $line) {
            $data = str_getcsv($line);
            if (isset($data[0]) && trim($data[0]) == $mobile_ref) {
                $mobile_items[] = ['global_idx' => $idx, 'time' => $data[3] ?? ''];
            }
        }
        
        // Sort mobile items by time descending to match the displayed order
        usort($mobile_items, fn($a, $b) => strtotime($b['time']) - strtotime($a['time']));
        
        if (isset($mobile_items[$delete_index])) {
            $global_idx_to_delete = $mobile_items[$delete_index]['global_idx'];
            foreach ($lines as $idx => $line) {
                if ($idx !== $global_idx_to_delete) {
                    $new_lines[] = $line;
                }
            }
            file_put_contents("old_codes.csv", implode(PHP_EOL, $new_lines) . (empty($new_lines) ? "" : PHP_EOL));
        }
    }
    // Refresh the page with the same mobile search
    $mobile = $mobile_ref;
}

if (isset($_POST['mobile']) || !empty($mobile)) {
    $mobile = !empty($mobile) ? $mobile : trim($_POST['mobile']);
    if (!preg_match('/^01[3-9][0-9]{8}$/', $mobile)) {
        $error_message = "অবৈধ মোবাইল নম্বর ফর্ম্যাট! অনুগ্রহ করে একটি বৈধ ১১-সংখ্যার নম্বর প্রবেশ করুন।";
    } else {
        if (file_exists("old_codes.csv")) {
            $lines = file("old_codes.csv", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                $data = str_getcsv($line);
                if (isset($data[0]) && trim($data[0]) == $mobile) {
                    $history[] = [
                        'mobile' => $data[0],
                        'package_id' => $data[1] ?? 'N/A',
                        'package_name' => isset($data[1]) ? getPackageDetails($data[1])['name'] : 'N/A',
                        'code' => $data[2] ?? 'N/A',
                        'time' => $data[3] ?? 'N/A'
                    ];
                }
            }
            if (!empty($history)) {
                usort($history, fn($a, $b) => strtotime($b['time']) - strtotime($a['time']));
            } else {
                 $error_message = "এই মোবাইল নম্বরের জন্য কোন ক্রয় ইতিহাস পাওয়া যায়নি।";
            }
        } else {
            $error_message = "এই মোবাইল নম্বরের জন্য কোন ক্রয় ইতিহাস পাওয়া যায়নি।";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="image/favicon.png">
  <title>ক্রয় ইতিহাস</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Noto Sans Bengali', sans-serif; color: #1e293b; line-height: 1.6; overflow-x: hidden; background: #fff; font-weight: 500; }
    .mandala-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%), radial-gradient(circle at 20% 80%, rgba(245, 158, 11, 0.08) 0%, transparent 40%), radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.08) 0%, transparent 40%), radial-gradient(circle at 80% 80%, rgba(236, 72, pink, 0.08) 0%, transparent 40%); pointer-events: none; z-index: 0; }
    .content-wrapper { position: relative; z-index: 1; display: flex; flex-direction: column; min-height: 100vh; }
    .navbar { background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #8b5cf6 100%); box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25); padding: 1rem 0; backdrop-filter: blur(10px); }
    .navbar-brand { font-size: 1.8rem; font-weight: 800; color: white !important; }
    .nav-link { color: rgba(255, 255, 255, 0.8) !important; font-weight: 600; margin: 0 0.5rem; }
    .main-container { flex: 1; padding: 2rem; position: relative; z-index: 1; }
    .page-header { text-align: center; margin-bottom: 2.5rem; }
    .page-header h1 { font-size: 2.5rem; font-weight: 800; background: linear-gradient(135deg, #ec4899, #f43f5e, #fb923c); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
    .form-card { background: white; border-radius: 1.5rem; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1); margin-bottom: 2rem; }
    .form-card-header { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); padding: 1.5rem; text-align: center; color: white; border-radius: 1.5rem 1.5rem 0 0; }
    .form-card-body { padding: 2rem; }
    .btn-search { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; border: none; border-radius: 50px; padding: 1rem; font-weight: 700; width: 100%; box-shadow: 0 10px 25px rgba(6, 182, 212, 0.3); }
    .btn-copy { background: #10b981; color: white; border: none; border-radius: 50px; padding: 0.5rem 1rem; font-weight: 600; font-size: 0.85rem; margin-right: 5px; }
    .btn-delete { background: #f43f5e; color: white; border: none; border-radius: 50px; padding: 0.5rem 1rem; font-weight: 600; font-size: 0.85rem; }
    .history-table { background: white; border-radius: 1.5rem; overflow: hidden; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1); }
    .table thead th { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; padding: 1.2rem; text-align: center; }
    .table tbody td { padding: 1.2rem; vertical-align: middle; text-align: center; }
    .table-code { background: #fef3c7; border-radius: 0.8rem; padding: 0.6rem; font-weight: 700; color: #92400e; font-family: monospace; }
    footer { background: #1e293b; color: white; padding: 1.5rem 0; text-align: center; margin-top: auto; }
  </style>
</head>
<body>
  <div class="mandala-bg"></div>
  <div class="content-wrapper">
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-wifi"></i> ShishirWiFi</a>
        <div class="ms-auto">
          <a class="nav-link d-inline-block" href="index.php">হোম</a>
          <a class="nav-link d-inline-block" href="admin.php">Admin</a>
        </div>
      </div>
    </nav>

    <div class="main-container container">
      <div class="page-header">
        <h1><i class="bi bi-clock-history"></i> বিক্রয় ইতিহাস</h1>
        <p>আপনার সমস্ত বিক্রয় রেকর্ড এখানে দেখুন</p>
      </div>

      <div class="form-card mx-auto" style="max-width: 600px;">
        <div class="form-card-header"><h3><i class="bi bi-search"></i> নম্বর দিয়ে খুঁজুন</h3></div>
        <div class="form-card-body">
          <form method="post" action="history.php">
            <div class="form-floating mb-3">
              <input type="tel" name="mobile" class="form-control" id="m" placeholder="017.." required maxlength="11" value="<?= htmlspecialchars($mobile) ?>">
              <label for="m">মোবাইল নম্বর</label>
            </div>
            <button type="submit" class="btn-search">ইতিহাস দেখুন</button>
          </form>
          <?php if ($error_message): ?><div class="alert alert-warning mt-3"><?= $error_message ?></div><?php endif; ?>
        </div>
      </div>

      <?php if (!empty($history)): ?>
        <div class="history-table mt-4">
          <div class="table-responsive">
            <table class="table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>প্যাকেজ</th>
                  <th>কোড</th>
                  <th>সময়</th>
                  <th>অ্যাকশন</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($history as $index => $entry): ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td><strong><?= htmlspecialchars($entry['package_name']) ?></strong></td>
                    <td><span class="table-code" id="c-<?= $index ?>"><?= htmlspecialchars($entry['code']) ?></span></td>
                    <td class="small text-muted"><?= date('d/m/y h:i A', strtotime($entry['time'])) ?></td>
                    <td style="white-space: nowrap;">
                      <button class="btn-copy" onclick="copyC('c-<?= $index ?>')">কপি</button>
                      <form method="post" style="display:inline;" onsubmit="return confirm('আপনি কি নিশ্চিত যে এই রেকর্ডটি মুছে ফেলতে চান?')">
                        <input type="hidden" name="delete_index" value="<?= $index ?>">
                        <input type="hidden" name="mobile_ref" value="<?= htmlspecialchars($mobile) ?>">
                        <button type="submit" class="btn-delete">মুছুন</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      <?php endif; ?>
    </div>
    <footer><p>&copy; ২০২৬ ShishirWiFi</p></footer>
  </div>

  <script>
  function copyC(id) {
    navigator.clipboard.writeText(document.getElementById(id).innerText).then(() => alert('কপি হয়েছে!'));
  }
  </script>
</body>
</html>
