<?php
require 'vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

require 'bkash_helper.php';

$bkash = new BkashHelper();
echo "<h1>bKash Token Grant Test</h1>";
echo "<p>Testing with URL: " . $_ENV['BKASH_BASE_URL'] . "</p>";

$token = $bkash->grant_token();

if ($token) {
    echo "<h2 style='color:green;'>SUCCESS! Token generated.</h2>";
    echo "<textarea style='width:100%; height:100px;'>$token</textarea>";
} else {
    echo "<h2 style='color:red;'>FAILED! Check debug_log.txt for details.</h2>";
    echo "<p>Common reasons: DNS Issue, Wrong Credentials, or Firewall.</p>";
}
?>
