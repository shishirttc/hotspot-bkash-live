<?php require_once 'uddoktapay_config.php'; ?>
<!DOCTYPE html>
<html lang="bn">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="icon" type="image/png" href="image/favicon.png">
  <title>ShishirWiFi - প্যাকেজ সমূহ</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Bengali:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
      font-size: 16px;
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
        font-weight: 500;
        transition: all 0.3s ease;
        margin: 0 0.5rem;
    }

    .nav-link:hover {
        color: white !important;
        transform: translateY(-2px);
    }

    /* ===== PACKAGES SECTION ===== */
    .packages-section {
        padding: 3rem 0;
        position: relative;
        z-index: 1;
    }

    .section-header {
        text-align: center;
        margin-bottom: 2.5rem;
    }

    .section-header h2 {
        font-size: 2.5rem;
        font-weight: 800;
        background: linear-gradient(135deg, #ec4899, #f43f5e, #fb923c, #fbbf24, #84cc16);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin: 0;
        font-family: 'Noto Sans Bengali', sans-serif;
        letter-spacing: -1px;
    }

    /* ===== COLOR SCHEMES FOR PACKAGES ===== */
    .pkg-5h { --pkg-primary: #ec4899; --pkg-light: #f472b6; --pkg-dark: #be185d; }
    .pkg-1d { --pkg-primary: #f43f5e; --pkg-light: #f87171; --pkg-dark: #be123c; }
    .pkg-3d { --pkg-primary: #f97316; --pkg-light: #fb923c; --pkg-dark: #c2410c; }
    .pkg-7d { --pkg-primary: #eab308; --pkg-light: #facc15; --pkg-dark: #a16207; }
    .pkg-15d { --pkg-primary: #84cc16; --pkg-light: #bfef45; --pkg-dark: #4f7c04; }
    .pkg-30d { --pkg-primary: #10b981; --pkg-light: #34d399; --pkg-dark: #047857; }

    /* ===== PRICING CARDS ===== */
    .pricing-card {
        background: white;
        border: none;
        border-radius: 1.5rem;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .pricing-card:hover {
        transform: translateY(-12px);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
    }

    .pricing-card.featured {
        transform: scale(1.06);
    }

    .pricing-card.featured:hover {
        transform: scale(1.06) translateY(-12px);
    }

    .pricing-badge {
        position: absolute;
        top: -1px;
        right: 10px;
        background: linear-gradient(135deg, var(--pkg-primary), var(--pkg-light));
        color: white;
        padding: 0.6rem 1.2rem;
        border-radius: 0 0 1rem 1rem;
        font-size: 0.8rem;
        font-weight: 700;
        z-index: 5;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
    }

    .pricing-card-header {
        background: linear-gradient(135deg, var(--pkg-primary) 0%, var(--pkg-light) 100%);
        padding: 1.8rem 1.2rem;
        text-align: center;
        color: white;
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .pricing-card-header::after {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 100px;
        height: 100px;
        background: radial-gradient(circle, rgba(255,255,255,0.3), transparent 70%);
        border-radius: 50%;
    }

    .card-icon {
        width: 70px;
        height: 70px;
        background: rgba(255, 255, 255, 0.25);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        color: white;
        margin-bottom: 0.8rem;
        border: 2px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .pricing-card-header h3 {
        color: white;
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0 0 0.6rem 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        font-family: 'Noto Sans Bengali', sans-serif;
        letter-spacing: -0.5px;
    }

    .price {
        color: white;
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 0.3rem;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .price-tag {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .pricing-card-body {
        padding: 1.5rem 1.2rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin-bottom: 1.5rem;
    }

    .feature-list li {
        padding: 0.5rem 0;
        font-size: 0.95rem;
        color: #64748b;
        display: flex;
        align-items: center;
        font-weight: 600;
        font-family: 'Noto Sans Bengali', sans-serif;
    }

    .feature-list i {
        color: var(--pkg-primary);
        margin-right: 0.6rem;
        font-size: 1rem;
    }

    .btn-buy {
        background: linear-gradient(135deg, var(--pkg-primary), var(--pkg-light));
        color: white;
        border: none;
        border-radius: 50px;
        padding: 0.9rem;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
        margin-top: auto;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        cursor: pointer;
        font-family: 'Noto Sans Bengali', sans-serif;
        letter-spacing: -0.5px;
    }

    .btn-buy:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);
        color: white;
        filter: brightness(1.08);
    }

    .btn-buy:active {
        transform: translateY(0);
    }

    .btn-buy i {
        margin-right: 0.4rem;
    }

    /* ===== FOOTER ===== */
    footer {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        color: white;
        padding: 2.5rem 0 1rem;
        margin-top: 2rem;
    }

    footer h5 {
        font-weight: 700;
        margin-bottom: 1rem;
        color: white;
        font-family: 'Noto Sans Bengali', sans-serif;
        font-size: 1.1rem;
    }

    footer p, footer a {
        color: rgba(255, 255, 255, 0.7);
        font-size: 0.9rem;
        margin-bottom: 0.5rem;
        transition: all 0.3s ease;
    }

    footer a:hover {
        color: white;
        text-decoration: none;
    }

    footer a i:hover {
        transform: scale(1.2) rotate(10deg);
    }

    .footer-bottom {
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 1.5rem;
        margin-top: 1.5rem;
        text-align: center;
        font-size: 0.9rem;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .section-header h2 {
            font-size: 1.8rem;
        }
        .pricing-card.featured {
            transform: scale(1);
        }
        .pricing-card.featured:hover {
            transform: scale(1) translateY(-12px);
        }
        .price {
            font-size: 1.8rem;
        }
        .pricing-card-header h3 {
            font-size: 1.1rem;
        }
        .packages-section {
            padding: 2rem 0;
        }
    }
  </style>
</head>
<body>
  <!-- Mandala Background -->
  <div class="mandala-bg"></div>
  
  <div class="content-wrapper">
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
      <div class="container">
        <a class="navbar-brand" href="index.php">
          <i class="bi bi-wifi"></i>ShishirWiFi
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#packages"><i class="bi bi-box"></i> প্যাকেজ</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="history.php"><i class="bi bi-clock-history"></i> ইতিহাস</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="admin.php"><i class="bi bi-gear"></i> Admin</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- PACKAGES SECTION -->
    <section class="packages-section" id="packages">
      <div class="container">
        <div class="section-header">
          <h2>আমাদের প্যাকেজগুলি</h2>
        </div>

        <div class="row g-4 justify-content-center">
          <?php 
            $package_icons = [
                '5h' => 'bi-router',
                '1d' => 'bi-router',
                '3d' => 'bi-router',
                '7d' => 'bi-router',
                '15d' => 'bi-router',
                '30d' => 'bi-router'
            ];
            $featured_package = '7d';
            
            foreach ($allPackages as $id => $pkg):
                $icon = $package_icons[$id] ?? 'bi-wifi';
                $is_featured = ($id === $featured_package);
                $pkg_class = "pkg-" . $id;
                $is_available = isCodeAvailable($id);
          ?>
            <div class="col-lg-4 col-md-6">
              <div class="pricing-card <?= $pkg_class ?> <?= $is_featured ? 'featured' : '' ?> <?= !$is_available ? 'opacity-75' : '' ?>">
                <?php if ($is_featured && $is_available): ?>
                <div class="pricing-badge">সবচেয়ে জনপ্রিয়</div>
                <?php endif; ?>

                <?php if (!$is_available): ?>
                <div class="pricing-badge bg-danger">স্টক নেই</div>
                <?php endif; ?>
                
                <div class="pricing-card-header" style="<?= !$is_available ? 'filter: grayscale(1);' : '' ?>">
                  <div class="card-icon">
                    <i class="bi <?= htmlspecialchars($icon) ?>"></i>
                  </div>
                  <h3><?= htmlspecialchars($pkg['name']) ?></h3>
                  <div class="price">৳<?= htmlspecialchars($pkg['price']) ?></div>
                  <div class="price-tag">প্রতিটি কোডের জন্য</div>
                </div>

                <div class="pricing-card-body">
                  <ul class="feature-list">
                    <li><i class="bi bi-check-circle-fill"></i>মেয়াদী কল: <?= htmlspecialchars($pkg['name']) ?></li>
                    <li><i class="bi bi-check-circle-fill"></i>উচ্চগতির ইন্টারনেট</li>
                    <!-- <li><i class="bi bi-check-circle-fill"></i>তাৎক্ষণিক অ্যাক্সেস</li>
                    <li><i class="bi bi-check-circle-fill"></i>নিরবচ্ছিন্ন সংযোগ</li>
                    <li><i class="bi bi-check-circle-fill"></i>২৪/৭ সাপোর্ট</li> -->
                  </ul>

                  <form action="number.php" method="post">
                    <input type="hidden" name="package" value="<?= htmlspecialchars($id) ?>">
                    <input type="hidden" name="price" value="<?= htmlspecialchars($pkg['price']) ?>">
                    <button type="submit" class="btn btn-buy w-100" <?= !$is_available ? 'disabled' : '' ?>>
                      <i class="bi <?= $is_available ? 'bi-cart-check-fill' : 'bi-exclamation-triangle-fill' ?>"></i> 
                      <?= $is_available ? 'এখনই কিনুন' : 'স্টক শেষ' ?>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer>
      <div class="container">
        <div class="row g-4 mb-4">
          <div class="col-md-3 col-sm-6">
            <h5><i class="bi bi-wifi"></i> ShishirWiFi</h5>
            <p>সেরা WiFi সেবা সাশ্রয়ী মূল্যে</p>
          </div>
          <div class="col-md-3 col-sm-6">
            <h5>দ্রুত লিংক</h5>
            <ul class="list-unstyled">
              <li><a href="#packages">প্যাকেজ</a></li>
              <li><a href="history.php">ইতিহাস</a></li>
              <li><a href="admin.php">Admin</a></li>
            </ul>
          </div>
          <div class="col-md-3 col-sm-6">
            <h5>যোগাযোগ</h5>
            <ul class="list-unstyled">
              <li><i class="bi bi-telephone"></i> +88 01XXX XXX XXX</li>
              <li><i class="bi bi-envelope"></i> support@shishirwifi.com</li>
            </ul>
          </div>
          <div class="col-md-3 col-sm-6">
            <h5>সোশ্যাল মিডিয়া</h5>
            <div>
              <a href="#" class="me-3"><i class="bi bi-facebook"></i></a>
              <a href="#" class="me-3"><i class="bi bi-twitter"></i></a>
              <a href="#" class="me-3"><i class="bi bi-instagram"></i></a>
              <a href="#"><i class="bi bi-youtube"></i></a>
            </div>
          </div>
        </div>

        <div class="footer-bottom">
          <p>&copy; 2026 ShishirWiFi. সকল অধিকার সংরক্ষিত।</p>
        </div>
      </div>
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
