<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>bKash PHP Demo</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f3f4f6; }
        .card { background: white; padding: 2rem; border-radius: 1rem; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); text-align: center; max-width: 400px; width: 100%; }
        .btn { background-color: #e2136e; color: white; padding: 1rem 2rem; border: none; border-radius: 0.5rem; font-size: 1.1rem; cursor: pointer; width: 100%; font-weight: bold; }
        .btn:hover { background-color: #c20e5d; }
        .price { font-size: 1.5rem; color: #e2136e; font-weight: bold; margin: 1rem 0; }
    </style>
</head>
<body>
    <div class="card">
        <img src="https://logos-download.com/wp-content/uploads/2022/01/BKash_Logo_icon.png" alt="bKash" style="width: 60px; margin-bottom: 1rem;">
        <h2>Premium Subscription</h2>
        <div class="price">BDT 100.00</div>
        <p>Secure payment via bKash Sandbox</p>
        
        <!-- Link directly to create.php to start payment -->
        <a href="create.php" style="text-decoration: none;">
            <button class="btn">Pay with bKash</button>
        </a>
    </div>
</body>
</html>
