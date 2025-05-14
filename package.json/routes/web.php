<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\IMEIRegistrationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImeiController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\FormViewController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\FaspayController;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\PaymentSelectionController;

/*
|--------------------------------------------------------------------------
| Client Routes
|--------------------------------------------------------------------------
*/

// Test route for Faspay signature debugging
Route::get('/test-signature', function () {
    $user_id = config('faspay.user_id', 'bot36237');
    $password = config('faspay.password', 'p@ssw0rd');
    $merchant_id = config('faspay.merchant_id', '36237');
    $bill_no = 'TEST-' . time();
    
    // Correct signature format: sha1(md5(user_id + password + bill_no))
    $signature = sha1(md5($user_id . $password . $bill_no));
    
    // Different signature calculation methods for debugging
    $signatures = [
        'user_id' => $user_id,
        'password' => str_repeat('*', strlen($password)),
        'merchant_id' => $merchant_id,
        'bill_no' => $bill_no,
        'correct_signature' => $signature . ' (sha1(md5(user_id + password + bill_no)))',
    ];
    
    // Make a test request with the correct signature
    try {
        $testPayload = [
            'merchant_id' => $merchant_id,
            'bill_no' => $bill_no,
            'bill_date' => now()->format('Y-m-d H:i:s'),
            'bill_expired' => now()->addDay()->format('Y-m-d H:i:s'),
            'bill_gross' => '0',
            'bill_miscfee' => '0',
            'bill_total' => '10000',
            'bill_desc' => 'Test Signature',
            'cust_no' => '1',
            'cust_name' => 'Test Customer',
            'return_url' => route('payment.finish'),
            'msisdn' => '628123456789',
            'email' => 'test@example.com',
            'billing_address' => 'Test Address',
            'billing_address_city' => 'Test City',
            'billing_address_region' => 'Test Region',
            'billing_address_state' => 'Indonesia',
            'billing_address_poscode' => '12345',
            'billing_address_country_code' => 'ID',
            'receiver_name_for_shipping' => 'Test Customer',
            'shipping_address' => 'Test Address',
            'shipping_address_city' => 'Test City',
            'shipping_address_region' => 'Test Region',
            'shipping_address_state' => 'Indonesia',
            'shipping_address_poscode' => '12345',
            'shipping_address_country_code' => 'ID',
            'item' => [
                [
                    'product' => 'Test Product',
                    'qty' => '1',
                    'amount' => '10000'
                ]
            ],
            'signature' => $signature
        ];
        
        $response = Http::timeout(30)->post(
            'https://xpress-sandbox.faspay.co.id/v4/post',
            $testPayload
        );
        
        $signatures['test_response'] = [
            'status' => $response->status(),
            'body' => $response->body(),
            'json' => $response->json()
        ];
        
    } catch (\Exception $e) {
        $signatures['test_error'] = $e->getMessage();
    }
    
    return response()->json($signatures);
});

// Test route for advanced Faspay signature troubleshooting
Route::get('/test-faspay-signatures', function () {
    $userId = config('faspay.user_id', 'bot36237');
    $password = config('faspay.password', 'p@ssw0rd');
    $merchantId = config('faspay.merchant_id', '36237');
    $billNo = 'IMEI-00000001-1745735997'; // Bill no dari log error
    $requestType = 'Post Data Transaction';
    
    // Gunakan controller untuk generate berbagai signature
    $faspayController = app()->make(\App\Http\Controllers\FaspayController::class);
    $signatures = $faspayController->generateAlternativeSignatures(
        $userId, $password, $merchantId, $billNo, $requestType
    );
    
    // Tambah informasi environment
    $signatures['info'] = [
        'environment' => config('app.env'),
        'faspay_production' => config('faspay.is_production', false) ? 'Yes' : 'No',
        'log_signature' => '01a3d4a49df357f5a397d1eabce1e871554f474e', // Signature dari log
    ];
    
    // Cek apakah signature dari log cocok dengan format manapun
    $matchFormat = $faspayController->findMatchingSignatureFormat(
        $signatures['info']['log_signature'], 
        $signatures
    );
    
    $signatures['match_result'] = $matchFormat ? "Signature dari log cocok dengan format: $matchFormat" : "Signature dari log tidak cocok dengan format manapun";
    
    return response()->json($signatures);
});

Route::get('/test-faspay', function () {
    // Konfigurasi tetap
    $user_id = 'bot36237';
    $password = 'p@ssw0rd';
    $bill_no = 'IMEI-TEST-123456';

    // Hitung signature sesuai dokumentasi Faspay
    $signature_raw = $user_id . $password . $bill_no;
    $signature = md5($signature_raw);

    // Buat payload
    $payload = [
        'request' => 'Request Payment',
        'merchant_id' => '36237',
        'merchant' => 'Registrasi IMEI',
        'bill_no' => $bill_no,
        'bill_date' => now()->format('Y-m-d H:i:s'),
        'bill_expired' => now()->addDay()->format('Y-m-d H:i:s'),
        'bill_desc' => 'Tes koneksi Faspay',
        'bill_currency' => 'IDR',
        'bill_gross' => '100000.00',
        'bill_miscfee' => '0.00', // Harus ada! Jangan hilangin atau kosong
        'bill_total' => '100000.00',
        'cust_no' => '999',
        'cust_name' => 'Test User',
        'payment_channel' => '402',
        'pay_type' => '1',
        'terminal' => '10',
        'signature' => $signature,
        'item' => [[
            'product' => 'Tes Produk',
            'qty' => '1',
            'amount' => '100000.00',
            'payment_plan' => '01',
            'merchant_id' => '36237',
            'tenor' => '00'
        ]],
        'reserve1' => '6200000000000',
        'reserve2' => 'IMEI-TEST'
    ];

    // Kirim request ke endpoint Faspay
    $response = Http::timeout(30)->post('https://debit-sandbox.faspay.co.id/cvr/300011/10', $payload);

    // Tampilkan response langsung
    return response()->json([
        'payload' => $payload,
        'response' => $response->json(),
    ]);
});


// Test route for Faspay callback simulation
Route::get('/test-faspay-callback/{order_id}', function ($order_id) {
    // Log the test
    Log::info('Testing Faspay callback', ['order_id' => $order_id]);

    // Find the transaction to get accurate data
    $transaction = \App\Models\Transaction::where('order_id', $order_id)->with('imeiRegistration')->first();

    if (!$transaction) {
        return response()->json(
            [
                'status' => 'error',
                'message' => 'Transaction not found with order_id: ' . $order_id,
                'suggestion' => 'Please check if the order_id is correct. It should be in format: IMEI-XXXXXXXX-XXXXXXXXXX',
            ],
            404,
        );
    }

    // Log status before test
    Log::info('Status before test callback:', [
        'transaction_status' => $transaction->status,
        'imei_status' => $transaction->imeiRegistration->status,
    ]);

    // Check if we should use payment/callback or faspay/callback
    $usePaymentCallback = request()->has('payment');
    
    // URLs for both callback types
    $faspayCallbackUrl = url('/faspay/callback');
    $paymentCallbackUrl = url('/payment/callback');
    
    // Choose callback URL based on parameter
    $callbackUrl = $usePaymentCallback ? $paymentCallbackUrl : $faspayCallbackUrl;

    // Simulate Faspay callback data with proper format according to Faspay documentation
    $callbackData = [
        'request' => 'Payment Notification',
        'trx_id' => 'TEST-TRX-' . time(),
        'merchant_id' => config('faspay.merchant_id'),
        'merchant' => config('faspay.merchant_name', 'Registrasi IMEI'),
        'bill_no' => $order_id,
        'payment_reff' => 'null',
        'payment_date' => now()->format('Y-m-d H:i:s'),
        'payment_status_code' => '2', // 2 = paid/success
        'payment_status_desc' => 'Payment Success',
        'bill_total' => (string) $transaction->amount,
        'payment_total' => (string) $transaction->amount,
        'payment_channel_uid' => '402', // BCA VA
        'payment_channel' => 'BCA Virtual Account',
        'signature' => sha1(md5(config('faspay.user_id') . config('faspay.password') . $order_id . '2')),
    ];

    try {
        // First, display the callback URL that should be registered in Faspay dashboard
        Log::info('Using callback URL for test:', ['url' => $callbackUrl]);

        // Call the controller method directly - make sure to use complete namespace
        $controller = app()->make(\App\Http\Controllers\FaspayController::class);
        $request = new \Illuminate\Http\Request($callbackData);
        $response = $controller->callback($request);

        // Fetch updated data
        $updatedTransaction = \App\Models\Transaction::find($transaction->id);
        $updatedImei = \App\Models\ImeiRegistration::find($transaction->imei_registration_id);

        return response()->json([
            'message' => 'Test callback processed',
            'callback_url' => $callbackUrl,
            'callback_type' => $usePaymentCallback ? 'payment/callback' : 'faspay/callback',
            'callback_data' => $callbackData,
            'response' => $response->original ?? $response,
            'status_changes' => [
                'transaction_status' => [
                    'before' => $transaction->status,
                    'after' => $updatedTransaction->status,
                ],
                'imei_status' => [
                    'before' => $transaction->imeiRegistration->status,
                    'after' => $updatedImei->status,
                ],
            ],
            'next_steps' => ['Make sure to register this callback URL in your Faspay merchant dashboard:', $callbackUrl, 'Ensure your server can receive POST requests from Faspay servers', 'Check that your firewall allows incoming connections from Faspay IP addresses'],
        ]);
    } catch (\Exception $e) {
        Log::error('Error during test callback:', [
            'message' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return response()->json(
            [
                'status' => 'error',
                'message' => 'Test failed: ' . $e->getMessage(),
                'callback_url' => url('/faspay/callback'),
                'error_details' => $e->getTraceAsString(),
            ],
            500,
        );
    }
});

// Test route for Faspay callback simulation
Route::get('/test-callback', function () {
    return view('test-callback');
})->name('test.callback');

// Halaman Utama dan Pengecekan IMEI
Route::get('/', [ImeiController::class, 'index'])->name('home');
Route::post('/check-imei', [ImeiController::class, 'checkImei'])->name('check.imei');

// Registrasi IMEI
Route::get('/register/{imei}', [ImeiController::class, 'showRegistrationForm'])->name('register.form');
Route::post('/register', [ImeiController::class, 'register'])->name('register.submit');

// Pembayaran Routes
Route::prefix('payment')->group(function () {
    // Payment Selection - commented out to bypass this page
    // Route::get('/select/{id}', [PaymentSelectionController::class, 'showPaymentOptions'])->name('payment.select');
    
    // Payment Processing
    Route::get('/process/{id}', [PaymentController::class, 'process'])->name('payment.page');
    Route::get('/finish', [PaymentController::class, 'finish'])->name('payment.finish');
    Route::get('/unfinish', [PaymentController::class, 'unfinish'])->name('payment.unfinish');
    Route::get('/error', [PaymentController::class, 'error'])->name('payment.error');
    
    // Auto-redirect page for Faspay success page
    Route::get('/auto-redirect', function() {
        return view('client.payment-auto-redirect');
    })->name('payment.auto-redirect');
    
    // Faspay notification and callback endpoints - CRITICAL ROUTES
    Route::post('/callback', [FaspayController::class, 'callback'])->name('payment.callback');
    Route::post('/notif', [FaspayController::class, 'callback'])->name('payment.notif');
});

// Direct URL paths that Faspay might call (outside of prefix group)
Route::post('/payment/notif', [FaspayController::class, 'callback'])->name('payment.notif.direct');
Route::post('/payment/callback', [FaspayController::class, 'callback'])->name('payment.callback.direct');
Route::post('/faspay/callback', [FaspayController::class, 'callback'])->name('faspay.callback');

// Very important: Add a specific GET handler for /payment/notif (for Faspay)
Route::get('/payment/notif', [FaspayController::class, 'callback'])->name('payment.notif.get');
Route::get('/payment/callback', [FaspayController::class, 'callback'])->name('payment.callback.get');
Route::get('/faspay/callback', [FaspayController::class, 'callback'])->name('faspay.callback.get');

// Payment routes - MUST BE AFTER the specific routes above
Route::get('/payment/finish', [PaymentController::class, 'finish'])->name('payment.finish');
Route::get('/payment/{transaction}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/payment/{transaction}/process', [PaymentController::class, 'process'])->name('payment.process');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    // Redirect root admin ke login
    Route::get('/', function () {
        return redirect()->route('admin.login');
    });

    // Guest/Login Routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    });

    // Protected Admin Routes
    Route::middleware('auth:admin')->group(function () {
        // Authentication
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

        // Dashboard & Pages
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/pending', [DashboardController::class, 'pending'])->name('admin.pending');
        Route::get('/processing', [DashboardController::class, 'processing'])->name('admin.processing');
        Route::get('/active', [DashboardController::class, 'active'])->name('admin.active');

        // IMEI Management
        Route::prefix('imei')->group(function () {
            Route::post('/update-status', [DashboardController::class, 'updateStatus'])->name('admin.imei.update-status');
            Route::post('/activate', [DashboardController::class, 'activateImei'])->name('admin.imei.activate');
            Route::post('/mark-as-paid', [DashboardController::class, 'markAsPaid'])->name('admin.imei.mark-as-paid');
        });

        // Master Settings
        // Master Settings
        Route::prefix('settings')->group(function () {
            // Menampilkan halaman pengaturan
            Route::get('/', [DashboardController::class, 'settings'])->name('admin.settings');

            // Memproses pembaruan harga
            Route::post('/update-price', [DashboardController::class, 'updatePrice'])->name('admin.settings.update-price');
        });
    });
});

// Test route for Faspay callback simulation
Route::get('/test-faspay-callback', function () {
    return view('test-callback');
})->name('test.faspay.callback');

// Endpoint for testing Faspay callbacks - accepts both GET and POST methods for easy testing
Route::match(['get', 'post'], '/api/test-callback', function (Illuminate\Http\Request $request) {
    $billNo = $request->input('bill_no');
    $trxId = $request->input('trx_id') ?? 'TEST-TRX-' . time();
    $paymentStatusCode = $request->input('payment_status_code') ?? '2'; // Default to success
    
    if (!$billNo) {
        return response()->json([
            'status' => 'error',
            'message' => 'Missing bill_no parameter'
        ], 400);
    }
    
    try {
        // Find the transaction
        $transaction = \App\Models\Transaction::where('order_id', $billNo)
            ->orWhere('faspay_bill_no', $billNo)
            ->first();
        
        if (!$transaction) {
            return response()->json([
                'status' => 'error',
                'message' => "Transaction not found for bill_no: $billNo"
            ], 404);
        }
        
        // Get the IMEI registration
        $registration = \App\Models\ImeiRegistration::find($transaction->imei_registration_id);
        
        if (!$registration) {
            return response()->json([
                'status' => 'error',
                'message' => "IMEI registration not found for transaction: $billNo"
            ], 404);
        }
        
        // Update statuses based on payment_status_code
        if ($paymentStatusCode == '2') { // Success
            // Update transaction
            $transaction->update([
                'status' => 'paid',
                'paid_at' => now(),
                'faspay_trx_id' => $trxId
            ]);
            
            // Update IMEI registration
            $registration->update([
                'status' => 'paid'
            ]);
            
            return response()->json([
                'status' => 'success',
                'message' => "Transaction $billNo updated to paid status",
                'transaction_status' => $transaction->status,
                'imei_status' => $registration->status,
                'imei_number' => $registration->imei_number
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => "Invalid payment_status_code: $paymentStatusCode. Use '2' for success."
            ], 400);
        }
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Error processing test callback: ' . $e->getMessage()
        ], 500);
    }
});
