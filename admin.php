<?php
ob_start();
session_start();
require_once 'uddoktapay_config.php';

$password = 'admin123';
$error = '';

if (isset($_POST['password'])) {
    if ($_POST['password'] === $password) {
        $_SESSION['loggedin'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $error = 'পাসওয়ার্ড ভুল!';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (!isset($_SESSION['loggedin']) || !$_SESSION['loggedin']) {
    echo '<!DOCTYPE html><html lang="bn"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><link rel="icon" type="image/png" href="image/favicon.png"><title>Admin লগইন</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"><link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;600;700&display=swap" rel="stylesheet"><style>body{font-family:"Noto Sans Bengali",sans-serif;background:linear-gradient(135deg, #ec4899 0%, #f43f5e 50%, #fb923c 100%);min-height:100vh;display:flex;align-items:center;justify-content:center}.login-card{background:#fff;border:none;border-radius:2rem;box-shadow:0 30px 80px rgba(0,0,0,0.3);max-width:450px;width:100%;padding:2.5rem;animation:slideUp 0.5s ease}@keyframes slideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}.login-card h2{font-size:2rem;font-weight:800;color:#1e293b;margin-bottom:1.5rem;letter-spacing:-0.5px}.form-floating>label{color:#64748b;font-weight:600}.form-control{border:2px solid #e2e8f0;border-radius:1rem;padding:1rem;font-weight:600;font-size:1rem}.form-control:focus{border-color:#6366f1;box-shadow:0 0 0 0.2rem rgba(99,102,241,0.1)}.btn-login{background:linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);color:white;border:none;border-radius:50px;padding:1rem;font-weight:700;font-size:1.1rem;width:100%;transition:all 0.3s ease;box-shadow:0 10px 25px rgba(99,102,241,0.3)}.btn-login:hover{transform:translateY(-3px);box-shadow:0 15px 40px rgba(99,102,241,0.4);color:white}.alert-danger{background:#fee2e2;border:none;border-left:4px solid #ef4444;color:#991b1b;border-radius:1rem}</style></head><body><div class="login-card"><h2 class="text-center"><i class="bi bi-lock-fill"></i> অ্যাডমিন প্যানেল</h2><form method="post"><div class="form-floating mb-3"><input type="password" name="password" class="form-control" id="floatingPassword" placeholder="পাসওয়ার্ড" required><label for="floatingPassword">অ্যাডমিন পাসওয়ার্ড</label></div><button class="btn btn-login" type="submit">লগইন করুন <i class="bi bi-arrow-right-circle-fill"></i></button>';
    if ($error) echo '<div class="alert alert-danger mt-3"><i class="bi bi-exclamation-circle-fill"></i> '.$error.'</div>';
    echo '</form></div></body></html>';
    exit;
}

$success_message = '';
$error_message = '';
$page = $_GET['page'] ?? 'dashboard';

// Logic for actions
if (isset($_GET['action'])) {
    switch ($_GET['action']) {
        case 'clear_history':
            file_put_contents('old_codes.csv', '');
            $success_message = "সমস্ত ক্রয় ইতিহাস মুছে দেওয়া হয়েছে।";
            $page = 'history';
            break;
        case 'delete_history_item':
            $line_index = (int)$_GET['index'];
            if (file_exists('old_codes.csv')) {
                $lines = file('old_codes.csv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                if (isset($lines[$line_index])) {
                    unset($lines[$line_index]);
                    file_put_contents('old_codes.csv', implode(PHP_EOL, $lines) . (empty($lines) ? '' : PHP_EOL));
                    $success_message = 'রেকর্ডটি সফলভাবে মুছে ফেলা হয়েছে।';
                }
            }
            $page = 'history';
            break;
        case 'delete_code':
            $package_id = $_GET['package_id'];
            $code_to_delete = $_GET['code'];
            $codeFile = "codes/{$package_id}.csv";
            if (file_exists($codeFile)) {
                $codes = file($codeFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                $initial_count = count($codes);
                $codes = array_filter($codes, fn($c) => trim($c) !== trim($code_to_delete));
                if (count($codes) < $initial_count) {
                    file_put_contents($codeFile, implode(PHP_EOL, $codes) . (empty($codes) ? '' : PHP_EOL));
                    $success_message = 'কোড সফলভাবে মুছে দেওয়া হয়েছে।';
                }
            }
            $page = 'manage_codes';
            break;
    }
}

if (isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'add_codes':
            $package = $_POST['package'];
            $codes_input = trim($_POST['codes']);
            if (!empty($package) && !empty($codes_input)) {
                $codeFile = "codes/{$package}.csv";
                $input_lines = array_map('trim', explode("\n", $codes_input));
                $input_lines = array_filter($input_lines);
                
                $all_existing = [];
                $files = glob("codes/*.csv");
                foreach ($files as $f) { $all_existing = array_merge($all_existing, file($f, FILE_IGNORE_NEW_LINES)); }
                if (file_exists('old_codes.csv')) {
                    $hist = file('old_codes.csv', FILE_IGNORE_NEW_LINES);
                    foreach ($hist as $l) { $d = str_getcsv($l); if(isset($d[2])) $all_existing[] = trim($d[2]); }
                }
                $all_existing = array_map('trim', array_unique($all_existing));
                $codes_to_add = array_filter($input_lines, fn($c) => !in_array($c, $all_existing));
                
                if (!empty($codes_to_add)) {
                    if (!file_exists('codes')) mkdir('codes', 0777, true);
                    file_put_contents($codeFile, implode(PHP_EOL, $codes_to_add) . PHP_EOL, FILE_APPEND);
                    $_SESSION['success_message'] = count($codes_to_add) . ' টি কোড যোগ হয়েছে।';
                } else { $_SESSION['error_message'] = 'সব কোড ইতিমধ্যে আছে।'; }
            }
            header("Location: admin.php?page=manage_codes&package_id=$package");
            exit;
        case 'edit_code':
            $package_id = $_POST['package_id'];
            $old_code = $_POST['old_code'];
            $new_code = trim($_POST['new_code']);
            $codeFile = "codes/{$package_id}.csv";
            if (file_exists($codeFile) && !empty($new_code)) {
                $codes = file($codeFile, FILE_IGNORE_NEW_LINES);
                foreach ($codes as $k => $v) if(trim($v) === trim($old_code)) $codes[$k] = $new_code;
                file_put_contents($codeFile, implode(PHP_EOL, $codes) . PHP_EOL);
                $_SESSION['success_message'] = 'কোড আপডেট হয়েছে।';
            }
            header("Location: admin.php?page=manage_codes&package_id=$package_id");
            exit;
        case 'unified_search':
            $search_query = trim($_POST['search_query']);
            header("Location: admin.php?page=dashboard&search=".urlencode($search_query));
            exit;
    }
}

if (isset($_SESSION['success_message'])) { $success_message = $_SESSION['success_message']; unset($_SESSION['success_message']); }
if (isset($_SESSION['error_message'])) { $error_message = $_SESSION['error_message']; unset($_SESSION['error_message']); }

// Load History
$history_data = [];
if (file_exists("old_codes.csv")) {
    $lines = file("old_codes.csv", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $idx => $line) {
        $data = str_getcsv($line);
        $history_data[] = [
            'original_idx' => $idx,
            'mobile' => $data[0] ?? 'N/A',
            'package_id' => $data[1] ?? 'N/A',
            'package_name' => isset($data[1]) ? getPackageDetails($data[1])['name'] : 'N/A',
            'code' => $data[2] ?? 'N/A',
            'time' => $data[3] ?? 'N/A'
        ];
    }
}

// Month filtering logic
$history_months = [];
foreach ($history_data as $e) { if (!empty($e['time']) && $e['time'] !== 'N/A') { $m = date('Y-m', strtotime($e['time'])); if (!in_array($m, $history_months)) $history_months[] = $m; } }
sort($history_months); $history_months = array_reverse($history_months);
$selected_month = $_GET['month'] ?? 'all';
$filtered_history = ($selected_month === 'all') ? $history_data : array_filter($history_data, fn($e) => !empty($e['time']) && date('Y-m', strtotime($e['time'])) == $selected_month);
$filtered_history = array_reverse($filtered_history);

$total_available = 0;
foreach ($allPackages as $id => $p) { $f = "codes/{$id}.csv"; if (file_exists($f)) $total_available += count(file($f, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES)); }
$total_sales = array_reduce($history_data, fn($c, $e) => $c + (getPackageDetails($e['package_id'])['price'] ?? 0), 0);

$search_query = $_GET['search'] ?? '';
$search_results = [];
$available_result = null;

if (!empty($search_query)) {
    // Search in history (claimed codes) - find ALL matches
    foreach ($history_data as $e) {
        if ($e['code'] === $search_query || $e['mobile'] === $search_query) {
            $search_results[] = $e;
        }
    }
    
    // If no history found, check if it's an available code
    if (empty($search_results)) {
        foreach ($allPackages as $pid => $pdt) {
            $f = "codes/{$pid}.csv";
            if (file_exists($f)) {
                $cf = file($f, FILE_IGNORE_NEW_LINES);
                if (in_array($search_query, array_map('trim', $cf))) {
                    $available_result = ['package_name' => $pdt['name'], 'code' => $search_query];
                    break;
                }
            }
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
    <title>Admin প্যানেল - ShishirWiFi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Noto Sans Bengali', sans-serif; background: #fff; color: #1e293b; padding-top: 60px; }
        @media (min-width: 992px) { body { padding-top: 0; padding-left: 260px; } }
        .mandala-bg { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.05) 0%, transparent 50%), radial-gradient(circle at 20% 80%, rgba(245, 158, 11, 0.05) 0%, transparent 40%), radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.05) 0%, transparent 40%), radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.05) 0%, transparent 40%); pointer-events: none; z-index: 0; }
        .sidebar { background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: white; position: fixed; left: 0; top: 0; width: 260px; height: 100vh; padding: 1.5rem; z-index: 1000; box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25); }
        .sidebar-header { font-size: 1.5rem; font-weight: 800; text-align: center; margin-bottom: 2rem; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.8); font-weight: 600; padding: 0.8rem 1rem; border-radius: 0.8rem; margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.8rem; transition: 0.3s; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255, 255, 255, 0.2); color: white; }
        .main-content { position: relative; z-index: 1; padding: 2rem; min-height: 100vh; }
        .mobile-header { position: fixed; top: 0; left: 0; right: 0; background: #6366f1; color: white; padding: 1rem; z-index: 999; display: none; justify-content: space-between; }
        @media (max-width: 991px) { .mobile-header { display: flex; } .sidebar { display: none; } }
        .card { border: none; border-radius: 1.5rem; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08); margin-bottom: 1.5rem; overflow: hidden; }
        .stat-card { color: white; padding: 1.5rem; text-align: center; height: 100%; border-radius: 1.5rem; }
        .stat-card.green { background: linear-gradient(135deg, #10b981, #059669); }
        .stat-card.blue { background: linear-gradient(135deg, #06b6d4, #0891b2); }
        .stat-card.yellow { background: linear-gradient(135deg, #eab308, #ca8a04); }
        .stat-card .value { font-size: 2rem; font-weight: 800; margin-top: 0.5rem; }
        .nav-tabs .nav-link { border: none; font-weight: 700; color: #64748b; padding: 1rem 1.5rem; }
        .nav-tabs .nav-link.active { color: #6366f1; border-bottom: 3px solid #6366f1; }
        .btn { border-radius: 50px; font-weight: 700; }
        .table thead th { background: #f8fafc; color: #475569; font-weight: 700; padding: 1rem; border: none; }
        .table tbody td { padding: 1rem; vertical-align: middle; border-color: #f1f5f9; }
    </style>
</head>
<body>
    <div class="mandala-bg"></div>
    <div class="mobile-header d-lg-none"><h5><i class="bi bi-gear"></i> Admin</h5><button class="btn btn-sm btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#sidebarOff"><i class="bi bi-list"></i></button></div>
    
    <div class="sidebar d-none d-lg-block">
        <div class="sidebar-header">ShishirWiFi</div>
        <ul class="nav flex-column">
            <li><a class="nav-link <?= ($page == 'dashboard') ? 'active' : '' ?>" href="?page=dashboard"><i class="bi bi-speedometer2"></i> ড্যাশবোর্ড</a></li>
            <li><a class="nav-link <?= ($page == 'manage_codes') ? 'active' : '' ?>" href="?page=manage_codes"><i class="bi bi-code-square"></i> কোড ব্যবস্থাপনা</a></li>
            <li><a class="nav-link <?= ($page == 'history') ? 'active' : '' ?>" href="?page=history"><i class="bi bi-clock-history"></i> ইতিহাস</a></li>
        </ul>
        <ul class="nav flex-column mt-5">
            <li><a class="nav-link" href="index.php" target="_blank"><i class="bi bi-house-door"></i> হোম পেজে যান</a></li>
            <li><a class="nav-link text-warning" href="?logout=true"><i class="bi bi-box-arrow-left"></i> লগআউট</a></li>
        </ul>
    </div>

    <div class="main-content">
        <?php if ($success_message): ?><div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> <?= $success_message ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
        <?php if ($error_message): ?><div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle"></i> <?= $error_message ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

        <?php if ($page == 'dashboard'): ?>
            <h2 class="mb-4 fw-bold">ড্যাশবোর্ড</h2>
            <div class="row g-4 mb-4">
                <div class="col-md-4"><div class="stat-card green"><h6>মোট বিক্রয়</h6><div class="value">৳<?= number_format($total_sales, 0) ?></div></div></div>
                <div class="col-md-4"><div class="stat-card blue"><h6>উপলব্ধ কোড</h6><div class="value"><?= $total_available ?></div></div></div>
                <div class="col-md-4"><div class="stat-card yellow"><h6>ব্যবহৃত কোড</h6><div class="value"><?= count($history_data) ?></div></div></div>
            </div>
            <div class="card p-4">
                <h5 class="mb-3"><i class="bi bi-search"></i> কোড বা নম্বর খুঁজুন</h5>
                <form method="post" action="admin.php?page=dashboard">
                    <input type="hidden" name="action" value="unified_search">
                    <div class="input-group input-group-lg"><input type="text" name="search_query" class="form-control" placeholder="কোড বা ০১XXXXXXXXX" required value="<?= htmlspecialchars($search_query) ?>"><button class="btn btn-primary px-4">খুঁজুন</button></div>
                </form>
                
                <?php if (!empty($search_results)): ?>
                    <div class="mt-4">
                        <h6 class="mb-3 text-primary"><i class="bi bi-info-circle"></i> "<?= htmlspecialchars($search_query) ?>" এর জন্য পাওয়া রেকর্ডসমূহ (<?= count($search_results) ?> টি):</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <thead class="table-light"><tr><th>নম্বর</th><th>প্যাকেজ</th><th>কোড</th><th>সময়</th></tr></thead>
                                <tbody>
                                    <?php foreach($search_results as $r): ?>
                                        <tr>
                                            <td><strong><?= $r['mobile'] ?></strong></td>
                                            <td><?= $r['package_name'] ?></td>
                                            <td><code><?= $r['code'] ?></code></td>
                                            <td class="small"><?= date('d/m/y h:i A', strtotime($r['time'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php elseif ($available_result): ?>
                    <div class="mt-4 alert alert-success">
                        <i class="bi bi-check-circle"></i> কোড <strong><?= $available_result['code'] ?></strong> প্যাকেজ <strong><?= $available_result['package_name'] ?></strong> তে উপলব্ধ (এখনো বিক্রি হয়নি)।
                    </div>
                <?php elseif (!empty($search_query)): ?>
                    <div class="mt-4 alert alert-danger">
                        <i class="bi bi-exclamation-circle"></i> "<?= htmlspecialchars($search_query) ?>" এর জন্য কোনো রেকর্ড পাওয়া যায়নি।
                    </div>
                <?php endif; ?>
            </div>

        <?php elseif ($page == 'manage_codes'): ?>
            <h2 class="mb-4 fw-bold">কোড ব্যবস্থাপনা</h2>
            <div class="card"><div class="card-body p-0">
                <ul class="nav nav-tabs px-3 pt-3" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#v-codes">দেখুন ও সম্পাদনা</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#a-codes">নতুন কোড যোগ করুন</button></li>
                </ul>
                <div class="tab-content p-4">
                    <div class="tab-pane fade show active" id="v-codes">
                        <form method="get" class="mb-4"><input type="hidden" name="page" value="manage_codes">
                            <select name="package_id" class="form-select form-select-lg" onchange="this.form.submit()"><option value="">-- প্যাকেজ বেছে নিন --</option><?php foreach ($allPackages as $id => $p): ?><option value="<?= $id ?>" <?= (($_GET['package_id'] ?? '') == $id) ? 'selected' : '' ?>><?= $p['name'] ?></option><?php endforeach; ?></select>
                        </form>
                        <?php if ($spid = $_GET['package_id'] ?? null): $cf = "codes/$spid.csv"; $cds = file_exists($cf) ? file($cf, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : []; ?>
                            <div class="table-responsive"><table class="table"><thead><tr><th>#</th><th>কোড</th><th>অ্যাকশন</th></tr></thead><tbody>
                            <?php foreach($cds as $i => $c): ?><tr><td><?= $i+1 ?></td><td><strong><?= $c ?></strong></td><td>
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal" data-pkg="<?= $spid ?>" data-code="<?= $c ?>"><i class="bi bi-pencil"></i></button>
                                <a href="?page=manage_codes&action=delete_code&package_id=<?= $spid ?>&code=<?= urlencode($c) ?>" class="btn btn-sm btn-danger" onclick="return confirm('মুছবেন?')"><i class="bi bi-trash"></i></a>
                            </td></tr><?php endforeach; ?>
                            </tbody></table></div>
                        <?php endif; ?>
                    </div>
                    <div class="tab-pane fade" id="a-codes">
                        <form method="post"><input type="hidden" name="action" value="add_codes">
                            <div class="mb-3"><label class="form-label fw-bold">প্যাকেজ:</label><select name="package" class="form-select" required><option value="">বেছে নিন</option><?php foreach ($allPackages as $id => $p): ?><option value="<?= $id ?>"><?= $p['name'] ?></option><?php endforeach; ?></select></div>
                            <div class="mb-3"><label class="form-label fw-bold">কোডগুলো লিখুন:</label><textarea name="codes" class="form-control" rows="8" required></textarea></div>
                            <button type="submit" class="btn btn-primary w-100">যোগ করুন</button>
                        </form>
                    </div>
                </div>
            </div></div>

        <?php elseif ($page == 'history'): ?>
            <h2 class="mb-4 fw-bold">বিক্রয় ইতিহাস</h2>
            <div class="card">
                <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center">
                    <form method="get" class="d-flex gap-2"><input type="hidden" name="page" value="history">
                        <select name="month" class="form-select form-select-sm" onchange="this.form.submit()"><option value="all">সব সময়</option><?php foreach($history_months as $m): ?><option value="<?=$m?>" <?=($selected_month==$m)?'selected':''?>><?=date("F Y", strtotime($m."-01"))?></option><?php endforeach; ?></select>
                    </form>
                    <button class="btn btn-sm btn-danger" onclick="if(confirm('সব রেকর্ড মুছবেন?')) window.location='?page=history&action=clear_history'">সব মুছুন</button>
                </div>
                <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr><th>#</th><th>নম্বর</th><th>প্যাকেজ</th><th>কোড</th><th>সময়</th><th>অ্যাকশন</th></tr></thead><tbody>
                <?php foreach($filtered_history as $i=>$e): ?><tr><td><?=$i+1?></td><td><strong><?=$e['mobile']?></strong></td><td><?=$e['package_name']?></td><td><code><?=$e['code']?></code></td><td class="small"><?=date('d/m/y h:i A', strtotime($e['time']))?></td><td><a href="?page=history&action=delete_history_item&index=<?=$e['original_idx']?>" class="btn btn-sm text-danger" onclick="return confirm('মুছবেন?')"><i class="bi bi-trash"></i></a></td></tr><?php endforeach; ?>
                </tbody></table></div>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="editModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><form method="post"><div class="modal-header"><h5 class="modal-title">সম্পাদন</h5><button class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><input type="hidden" name="action" value="edit_code"><input type="hidden" name="package_id" id="edit-pkg"><input type="hidden" name="old_code" id="edit-old"><input type="text" name="new_code" id="edit-new" class="form-control" required></div><div class="modal-footer"><button type="submit" class="btn btn-primary">সেভ</button></div></form></div></div></div>
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebarOff"><div class="offcanvas-header"><h5 class="offcanvas-title">মেনু</h5><button class="btn-close" data-bs-dismiss="offcanvas"></button></div><div class="offcanvas-body"><ul class="nav flex-column"><li><a class="nav-link text-dark" href="?page=dashboard">ড্যাশবোর্ড</a></li><li><a class="nav-link text-dark" href="?page=manage_codes">কোড ব্যবস্থাপনা</a></li><li><a class="nav-link text-dark" href="?page=history">ইতিহাস</a></li><li><hr></li><li><a class="nav-link text-primary" href="index.php" target="_blank">হোম পেজে যান</a></li><li><a class="nav-link text-danger" href="?logout=true">লগআউট</a></li></ul></div></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const editModal = document.getElementById('editModal');
        if (editModal) {
            editModal.addEventListener('show.bs.modal', event => {
                const btn = event.relatedTarget;
                document.getElementById('edit-pkg').value = btn.getAttribute('data-pkg');
                document.getElementById('edit-old').value = btn.getAttribute('data-code');
                document.getElementById('edit-new').value = btn.getAttribute('data-code');
            });
        }
    </script>
</body>
</html>
