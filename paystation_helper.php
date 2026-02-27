<?php

class PaystationHelper {
    private $merchant_id;
    private $password;
    private $api_url = "https://api.paystation.com.bd";

    public function __construct() {
        global $config;
        $this->merchant_id = $config['paystation']['merchant_id'] ?? ($_ENV['PAYSTATION_MERCHANT_ID'] ?? '');
        $this->password = $config['paystation']['password'] ?? ($_ENV['PAYSTATION_PASSWORD'] ?? '');
    }

    public function initiate_payment($data) {
        $url = $this->api_url . "/initiate-payment";
        
        $data['merchantId'] = $this->merchant_id;
        $data['password'] = $this->password;

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    public function check_status($invoice_number) {
        $url = $this->api_url . "/transaction-status";
        
        $data = [
            'invoice_number' => $invoice_number
        ];

        $headers = [
            "merchantId: {$this->merchant_id}",
            "password: {$this->password}"
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 60);
        
        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }
}
