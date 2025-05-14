<?php

return [
    'merchant_id' => env('FASPAY_MERCHANT_ID', '36237'),
    'user_id' => env('FASPAY_USER_ID', 'bot36237'),
    'password' => env('FASPAY_PASSWORD', 'p@ssw0rd'),
    'merchant_name' => env('FASPAY_MERCHANT_NAME', 'Registrasi IMEI'),
    'is_production' => env('FASPAY_IS_PRODUCTION', false),
    // Standard Faspay API
    'base_url' => env('FASPAY_BASE_URL', 'https://debit-sandbox.faspay.co.id'),
    'transaction_endpoint' => env('FASPAY_TRANSACTION_ENDPOINT', '/cvr/300011/10'),
    
    // Faspay Xpress V4 API
    'xpress_base_url' => env('FASPAY_XPRESS_BASE_URL', 'https://xpress-sandbox.faspay.co.id'),
    'xpress_post_endpoint' => env('FASPAY_XPRESS_POST_ENDPOINT', '/v4/post'),
    'xpress_inquiry_endpoint' => env('FASPAY_XPRESS_INQUIRY_ENDPOINT', '/v4/inquiry-payment-status'),
    'xpress_cancel_endpoint' => env('FASPAY_XPRESS_CANCEL_ENDPOINT', '/v4/cancel'),
    
    // Callback URLs
    'callback_url' => env('FASPAY_CALLBACK_URL', 'https://bukaimei.com/payment/callback'),
    'notification_url' => env('FASPAY_NOTIFICATION_URL', 'https://bukaimei.com/payment/notif'),
    'return_url' => env('FASPAY_RETURN_URL', 'https://bukaimei.com/payment/finish'),
    
    'payment_channels' => [
        // Virtual Account
        'BCA_VA' => '702',
        'BNI_VA' => '801',
        'BRI_VA' => '800',
        'MANDIRI_VA' => '802',
        'PERMATA_VA' => '402',
        'SINARMAS_VA' => '818',
        'CIMB_VA' => '825',
        'BTN_VA' => '837',
        'MAYBANK_VA' => '408',
        'BSI_VA' => '723',
        
        // E-Wallet
        'LINKAJA' => '302',
        'OVO' => '812',
        'DANA' => '819',
        'SHOPEEPAY_QRIS' => '711',
        'SHOPEEPAY_APP' => '713',
        'LINKAJA_APP' => '716',
        'BCA_SAKUKU' => '704',
        
        // Online Banking
        'KLIKBCA' => '404',
        'BCA_KLIKPAY' => '405',
        'BRI_EPAY' => '401',
        'OCTO_CLICKS' => '700',
        'DANAMON_ONLINE' => '701',
        'MAYBANK2U' => '814',
        
        // Retail Outlets
        'INDOMARET' => '706',
        'ALFAGROUP' => '707',
        
        // Paylater
        'AKULAKU' => '807',
        'KREDIVO' => '709',
        'INDODANA' => '820',
        
        // Others
        'BRI_MOCASH' => '400',
        'UNICOUNT' => '410',
        'BSECURE' => '810',
    ],
]; 