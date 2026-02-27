<?php
class BkashHelper {
    private $base_url;
    private $app_key;
    private $app_secret;
    private $username;
    private $password;

    public function __construct() {
        $this->base_url = rtrim(trim($_ENV['BKASH_BASE_URL'] ?? 'https://tokenized.sandbox.bka.sh'), '/');
        // If the URL already contains v1.2.0-beta, don't append it again
        if (strpos($this->base_url, '/v1.2.0-beta/') === false) {
             $this->base_url .= '/v1.2.0-beta/tokenized/checkout';
        }

        $this->app_key = trim($_ENV['BKASH_APP_KEY'] ?? '');
        $this->app_secret = trim($_ENV['BKASH_APP_SECRET'] ?? '');
        $this->username = trim($_ENV['BKASH_USERNAME'] ?? '');
        $this->password = trim($_ENV['BKASH_PASSWORD'] ?? '');
    }

    private function get_headers($token = null) {
        if ($token) {
            return [
                'Content-Type: application/json',
                'Authorization: ' . $token,
                'X-APP-Key: ' . $this->app_key
            ];
        } else {
            return [
                'Content-Type: application/json',
                'username: ' . $this->username,
                'password: ' . $this->password
            ];
        }
    }

    public function grant_token() {
        $url = $this->base_url . '/token/grant';
        $data = [
            'app_key' => $this->app_key,
            'app_secret' => $this->app_secret
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->get_headers());
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $this->log("Grant Token Response ($http_status): " . $response);
        
        $result = json_decode($response, true);
        return isset($result['id_token']) ? $result['id_token'] : null;
    }

    public function create_payment($token, $amount, $invoice, $callback_url, $payerReference) {
        $url = $this->base_url . '/create';
        $data = [
            'mode' => '0011',
            'payerReference' => $payerReference,
            'callbackURL' => $callback_url,
            'amount' => $amount,
            'currency' => 'BDT',
            'intent' => 'sale',
            'merchantInvoiceNumber' => $invoice
        ];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->get_headers($token));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $this->log("Create Payment Response ($http_status): " . $response);
        
        return json_decode($response, true);
    }

    public function execute_payment($token, $paymentID) {
        $url = $this->base_url . '/execute';
        $data = ['paymentID' => $paymentID];
        
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this->get_headers($token));
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        $http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $this->log("Execute Payment Response ($http_status): " . $response);
        
        return json_decode($response, true);
    }

    private function log($message) {
        $log_file = __DIR__ . '/debug_log.txt';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($log_file, "[$timestamp] $message\n", FILE_APPEND);
    }
}
