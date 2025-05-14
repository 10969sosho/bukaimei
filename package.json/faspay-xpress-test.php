<?php

$config = [
    'merchant_id' => '36237',
    'user_id' => 'bot36237',
    'password' => 'p@ssw0rd',
    'merchant_name' => 'Buka IMEI',
    'is_production' => false,
    'xpress_base_url' => 'https://xpress-sandbox.faspay.co.id',
    'xpress_post_endpoint' => '/v4/post',
];

$billNo = 'INV' . time();
$billTotal = '1000000';

$signatureRaw = $config['user_id'] . $config['password'] . $billNo . $billTotal;
$signature = sha1(md5($signatureRaw));

$payload = [
    'merchant_id' => $config['merchant_id'],
    'bill_no' => $billNo,
    'bill_date' => date('Y-m-d H:i:s'),
    'bill_expired' => date('Y-m-d H:i:s', strtotime('+1 day')),
    'bill_gross' => '0',
    'bill_miscfee' => '0',
    'bill_total' => $billTotal,
    'bill_desc' => 'Test Payment Faspay Xpress',
    'cust_no' => '001',
    'cust_name' => 'Test Customer',
    'return_url' => 'https://bukaimei.com/payment/finish',
    'msisdn' => '628123456789',
    'email' => 'customer@example.com',
    'billing_address' => 'Jl. Test No. 123',
    'billing_address_city' => 'Jakarta',
    'billing_address_region' => 'DKI Jakarta',
    'billing_address_state' => 'Indonesia',
    'billing_address_poscode' => '10710',
    'billing_address_country_code' => 'ID',
    'receiver_name_for_shipping' => 'Test Customer',
    'shipping_address' => 'Jl. Test No. 123',
    'shipping_address_city' => 'Jakarta',
    'shipping_address_region' => 'DKI Jakarta',
    'shipping_address_state' => 'Indonesia',
    'shipping_address_poscode' => '10710',
    'shipping_address_country_code' => 'ID',
    'item' => [
        [
            'product' => 'Test Product',
            'qty' => '1',
            'amount' => $billTotal,
            'payment_plan' => '01',
            'merchant_id' => $config['merchant_id'],
            'tenor' => '00'
        ]
    ],
    'signature' => $signature
];

echo "Signature format: sha1(md5(user_id + password + bill_no + bill_total))\n";
echo "Signature raw: {$config['user_id']}{$config['password']}{$billNo}{$billTotal}\n";
echo "Signature value: $signature\n\n";

echo "Request Payload:\n";
echo json_encode($payload, JSON_PRETTY_PRINT) . "\n\n";

function makeRequest($url, $payload) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    return [
        'http_code' => $httpCode,
        'response' => $response,
        'error' => $error
    ];
}

$url = $config['xpress_base_url'] . $config['xpress_post_endpoint'];
echo "Sending request to $url...\n\n";

$result = makeRequest($url, $payload);

echo "HTTP Code: {$result['http_code']}\n";

if (!empty($result['error'])) {
    echo "Error: {$result['error']}\n";
}

if (!empty($result['response'])) {
    echo "Response:\n";
    $responseData = json_decode($result['response'], true);
    echo json_encode($responseData, JSON_PRETTY_PRINT) . "\n";
    
    if (isset($responseData['redirect_url'])) {
        echo "\nRedirect URL (You should open this in a browser to continue the payment process):\n";
        echo $responseData['redirect_url'] . "\n";
    }
}