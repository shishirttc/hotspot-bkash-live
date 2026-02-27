<?php
require_once 'uddoktapay_config.php';
$package_id = $_POST['package'] ?? '';
$price = $_POST['price'] ?? '';

if (!$package_id || !$price) die("Invalid request!");

$package_details = getPackageDetails($package_id);
$package_name = $package_details['name'];
?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="icon" type="image/png" href="image/favicon.png">
  <title>মোবাইল নম্বর প্রবেশ করুন</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    * {
        box-sizing: border-box;
    }

    body {
      font-family: 'Noto Sans Bengali', sans-serif;
      color: #1e293b;
      line-height: 1.6;
      overflow-x: hidden;
      background: #fff;
      font-weight: 500;
    }

    /* ===== MANDALA BACKGROUND ===== */
    .mandala-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: 
        radial-gradient(circle at 50% 50%, rgba(99, 102, 241, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 20% 80%, rgba(245, 158, 11, 0.08) 0%, transparent 40%),
        radial-gradient(circle at 80% 20%, rgba(16, 185, 129, 0.08) 0%, transparent 40%),
        radial-gradient(circle at 80% 80%, rgba(236, 72, 153, 0.08) 0%, transparent 40%);
      pointer-events: none;
      z-index: 0;
    }

    .content-wrapper {
      position: relative;
      z-index: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ===== NAVBAR ===== */
    .navbar {
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #8b5cf6 100%);
        box-shadow: 0 10px 30px rgba(99, 102, 241, 0.25);
        padding: 1rem 0;
        backdrop-filter: blur(10px);
    }

    .navbar-brand {
        font-size: 1.8rem;
        font-weight: 800;
        color: white !important;
        letter-spacing: -0.5px;
    }

    .navbar-brand i {
        margin-right: 0.5rem;
        font-size: 2rem;
    }

    .nav-link {
        color: rgba(255, 255, 255, 0.8) !important;
        font-weight: 600;
        transition: all 0.3s ease;
        margin: 0 0.5rem;
    }

    .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
    }

    /* ===== MAIN CONTAINER ===== */
    .main-container {
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    /* ===== FORM CARD ===== */
    .form-card {
      background: white;
      border: none;
      border-radius: 2rem;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.12);
      transition: all 0.3s ease;
      width: 100%;
      max-width: 500px;
      animation: slideUp 0.5s ease;
    }

    @keyframes slideUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .form-card:hover {
      box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15);
    }

    .card-header-gradient {
      background: linear-gradient(135deg, #ec4899 0%, #f43f5e 50%, #fb923c 100%);
      color: white;
      padding: 2rem 1.5rem;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .card-header-gradient::before {
      content: '';
      position: absolute;
      top: -50%;
      right: -10%;
      width: 200px;
      height: 200px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 50%;
    }

    .card-header-gradient h2 {
      font-size: 1.8rem;
      font-weight: 800;
      margin-bottom: 0.5rem;
      position: relative;
      z-index: 1;
      letter-spacing: -0.5px;
    }

    .card-header-gradient .icon {
      font-size: 3rem;
      margin-bottom: 1rem;
      display: block;
    }

    .card-body {
      padding: 2rem 1.5rem;
    }

    .package-info {
      background: linear-gradient(135deg, #eab308 0%, #facc15 100%);
      border-radius: 1.5rem;
      padding: 1.5rem;
      margin-bottom: 2rem;
      color: #8b5c00;
      box-shadow: 0 10px 25px rgba(234, 179, 8, 0.2);
    }

    .package-info .label {
      font-size: 0.9rem;
      font-weight: 600;
      opacity: 0.9;
      margin-bottom: 0.3rem;
    }

    .package-info .value {
      font-size: 1.5rem;
      font-weight: 800;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .package-info i {
      font-size: 1.8rem;
    }

    /* ===== FORM ELEMENTS ===== */
    .form-floating > label {
      color: #64748b;
      font-weight: 600;
    }

    .form-control {
      border: 2px solid #e2e8f0;
      border-radius: 1rem;
      padding: 1rem 1.2rem;
      font-size: 1rem;
      transition: all 0.3s ease;
      font-family: 'Noto Sans Bengali', sans-serif;
      font-weight: 600;
    }

    .form-control:focus {
      border-color: #ec4899;
      box-shadow: 0 0 0 0.2rem rgba(236, 72, 153, 0.1);
      background-color: #fdf2f8;
    }

    .form-control::placeholder {
      color: #cbd5e1;
      font-weight: 500;
    }

    /* ===== BUTTONS ===== */
    .btn-proceed {
      background: linear-gradient(135deg, #ec4899 0%, #f43f5e 50%, #fb923c 100%);
      color: white;
      border: none;
      border-radius: 50px;
      padding: 1.1rem;
      font-size: 1.1rem;
      font-weight: 700;
      transition: all 0.3s ease;
      box-shadow: 0 10px 25px rgba(236, 72, 153, 0.3);
      margin-bottom: 1rem;
      width: 100%;
      font-family: 'Noto Sans Bengali', sans-serif;
      letter-spacing: -0.5px;
    }

    .btn-proceed:hover {
      transform: translateY(-3px);
      box-shadow: 0 15px 40px rgba(236, 72, 153, 0.4);
      color: white;
      filter: brightness(1.05);
    }

    .btn-proceed i {
      margin-left: 0.5rem;
      transition: all 0.3s ease;
    }

    .btn-proceed:hover i {
      transform: translateX(5px);
    }

    .btn-back {
      background: white;
      color: #64748b;
      border: 2px solid #e2e8f0;
      border-radius: 50px;
      padding: 0.8rem 1.5rem;
      font-weight: 600;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      font-family: 'Noto Sans Bengali', sans-serif;
    }

    .btn-back:hover {
      background: #f8fafc;
      border-color: #ec4899;
      color: #ec4899;
      transform: translateX(-5px);
    }

    .btn-back-container {
      text-align: center;
      margin-top: 1rem;
    }

    /* ===== FOOTER ===== */
    footer {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        padding: 1.5rem 0;
        margin-top: auto;
        text-align: center;
        font-weight: 600;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .form-card {
            max-width: 95%;
            margin: 0 auto;
        }
        .card-header-gradient h2 {
            font-size: 1.5rem;
        }
        .card-header-gradient .icon {
            font-size: 2.5rem;
        }
        .main-container {
            padding: 1rem;
        }
    }
  </style>
</head>
<body>
  <!-- Mandala Background -->
  <div class="mandala-bg"></div>

  <div class="content-wrapper">
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark">
      <div class="container-fluid">
        <a class="navbar-brand" href="index.php">
          <i class="bi bi-wifi"></i>ShishirWiFi
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="index.php"><i class="bi bi-house"></i> হোম</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="history.php"><i class="bi bi-clock-history"></i> ইতিহাস</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="main-container">
      <div class="form-card">
        <div class="card-header-gradient">
          <span class="icon"><i class="bi bi-router"></i></span>
          <h2>আপনার নম্বর প্রবেশ করুন</h2>
        </div>

        <div class="card-body">
          <!-- PACKAGE INFO BOX -->
          <div class="package-info">
            <div class="label"><i class="bi bi-info-circle-fill"></i> নির্বাচিত প্যাকেজ</div>
            <div class="value">
              <i class="bi bi-router"></i>
              <?= htmlspecialchars($package_name) ?> - <strong>৳<?= htmlspecialchars($price) ?></strong>
            </div>
          </div>

          <!-- FORM -->
          <form action="start_payment.php" method="post">
            <input type="hidden" name="package" value="<?= htmlspecialchars($package_id) ?>">
            <input type="hidden" name="price" value="<?= htmlspecialchars($price) ?>">

            <div class="form-floating mb-3">
              <input type="tel" name="mobile" id="mobileNumber" class="form-control" placeholder="01712345678" required maxlength="11" pattern="01[3-9][0-9]{8}">
              <label for="mobileNumber"><i class="bi bi-telephone"></i> আপনার মোবাইল নম্বর</label>
            </div>

            <button type="submit" class="btn btn-proceed">
              পেমেন্টে যান <i class="bi bi-arrow-right-circle-fill"></i>
            </button>
          </form>

          <!-- BACK BUTTON -->
          <div class="btn-back-container">
            <a href="index.php" class="btn-back">
              <i class="bi bi-arrow-left"></i> প্যাকেজে ফিরে যান
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- FOOTER -->
    <footer>
      <p>&copy; ২০২৬ ShishirWiFi - সর্বোচ্চ মানের WiFi সেবা</p>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
