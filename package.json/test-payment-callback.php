<?php
// Simple test script to test Faspay callbacks

// Set the Bill No to test with
$billNo = 'IMEI-00000005-1746441308';

// Create both GET and POST test requests
echo "Testing GET callback to /payment/notif?bill_no=$billNo\n";
echo "------------------------------------------------------\n";

// Simulate GET request
$getUrl = "http://localhost:8000/payment/notif?bill_no=$billNo";
echo "GET URL: $getUrl\n";
echo "Calling URL in browser will simulate the GET callback\n\n";

// Test cases for empty GET callbacks
echo "Test Case: Empty GET callback to /payment/notif\n";
echo "---------------------------------------------\n";
$emptyGetUrl = "http://localhost:8000/payment/notif";
echo "Empty GET URL: $emptyGetUrl\n";
echo "Use this URL to test empty GET callbacks\n\n";

echo "Test Case: Empty GET callback to /payment/finish\n";
echo "----------------------------------------------\n";
$emptyFinishUrl = "http://localhost:8000/payment/finish";
echo "Empty Finish URL: $emptyFinishUrl\n";
echo "Use this URL to test empty finish callbacks\n\n";

echo "Test Case: GET callback to /payment/finish with bill_no\n";
echo "---------------------------------------------------\n";
$finishWithBillUrl = "http://localhost:8000/payment/finish?bill_no=$billNo";
echo "Finish URL with bill_no: $finishWithBillUrl\n";
echo "This should mark the transaction as paid\n\n";

// Create POST request payload
$postPayload = [
    'request' => 'Payment Notification',
    'trx_id' => 'TEST-TRX-' . time(),
    'merchant_id' => '36237',
    'merchant' => 'Buka IMEI',
    'bill_no' => $billNo,
    'payment_reff' => 'null',
    'payment_date' => date('Y-m-d H:i:s'),
    'payment_status_code' => '2', // 2 = paid/success
    'payment_status_desc' => 'Payment Success',
    'bill_total' => '300000.00',
    'payment_total' => '300000.00',
    'payment_channel_uid' => '402', // BCA VA
    'payment_channel' => 'BCA Virtual Account',
    'signature' => sha1(md5('bot36237' . 'p@ssw0rd' . $billNo . '2')),
];

echo "POST Payload for /payment/notif:\n";
echo json_encode($postPayload, JSON_PRETTY_PRINT) . "\n\n";

// Instructions for testing
echo "To test POST callback, use a tool like Postman or curl with this payload\n";
echo "POST URL: http://localhost:8000/payment/notif\n";
echo "Content-Type: application/json\n\n";

// Curl command example
echo "Example curl command:\n";
echo "curl -X POST \\\n";
echo "  http://localhost:8000/payment/notif \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -d '" . json_encode($postPayload) . "'\n";
echo "\n";

// Adding Xpress V4 format test
$xpressPayload = [
    'bill_no' => $billNo,
    'merchant_id' => '36237',
    'merchant' => 'Buka IMEI',
    'response_code' => '00',
    'response_desc' => 'Sukses'
];

echo "Xpress V4 format payload for POST to /payment/notif:\n";
echo json_encode($xpressPayload, JSON_PRETTY_PRINT) . "\n\n";

echo "Example curl command for Xpress V4 format:\n";
echo "curl -X POST \\\n";
echo "  http://localhost:8000/payment/notif \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -d '" . json_encode($xpressPayload) . "'\n";

// Test case for empty POST to payment/finish
echo "\nTest Case: Empty POST to /payment/finish\n";
echo "-------------------------------------\n";
echo "curl -X POST \\\n";
echo "  http://localhost:8000/payment/finish \\\n";
echo "  -H 'Content-Type: application/json' \\\n";
echo "  -d '{}'\n";
echo "This tests how the system handles POST requests to finish with no data\n"; 