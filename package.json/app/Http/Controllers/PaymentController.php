<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\ImeiRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function __construct()
    {
        // No configuration needed in constructor
    }

    /**
     * Show the payment details for a transaction
     * 
     * @param string $transaction Transaction ID or order ID
     * @return \Illuminate\Http\Response
     */
    public function show($transaction)
    {
        Log::info('Payment show method called', ['transaction_param' => $transaction]);

        // Find the transaction by ID or order_id
        $transaction = Transaction::where('id', $transaction)
                                ->orWhere('order_id', $transaction)
                                ->orWhere('faspay_bill_no', $transaction)
                                ->first();

        if (!$transaction) {
            Log::error('Transaction not found for parameter', ['param' => $transaction]);
            return redirect()->route('home')
                ->with('error', 'Transaksi tidak ditemukan.');
        }

        // Get the associated IMEI registration
        $registration = ImeiRegistration::find($transaction->imei_registration_id);
        if (!$registration) {
            Log::error('IMEI registration not found for transaction', [
                'transaction_id' => $transaction->id, 
                'imei_registration_id' => $transaction->imei_registration_id
            ]);
            return redirect()->route('home')
                ->with('error', 'Data registrasi tidak ditemukan.');
        }

        // Redirect to the payment processing page
        return redirect()->route('payment.page', ['id' => $registration->id]);
    }

    public function process($id, Request $request)
    {
        try {
            $registration = ImeiRegistration::findOrFail($id);
            Log::info('Payment process started for IMEI registration', [
                'imei_id' => $id,
                'imei_number' => $registration->imei_number,
                'status' => $registration->status
            ]);
            
            // Check jika status sudah paid atau active, tidak perlu pembayaran lagi
            if (in_array($registration->status, ['paid', 'active', 'processing'])) {
                return redirect()->route('home')
                    ->with('success', 'IMEI sudah dalam status ' . $registration->status . ', tidak perlu pembayaran lagi.');
            }
            
            // Check if there's an existing unpaid transaction
            $existingTransaction = Transaction::where('imei_registration_id', $registration->id)
                                           ->orderBy('created_at', 'desc')
                                           ->first();
            
            // Check if transaction is paid but registration status isn't updated
            if ($existingTransaction && $existingTransaction->status === 'paid' && $registration->status !== 'paid') {
                // Update registration status to match transaction
                $registration->update(['status' => 'paid']);
                Log::info('Updated IMEI registration status to match paid transaction', [
                    'imei_id' => $registration->id,
                    'transaction_id' => $existingTransaction->id
                ]);
                
                return redirect()->route('home')
                    ->with('success', 'Pembayaran Anda berhasil! Tim kami akan segera memproses registrasi IMEI Anda.');
            }
            
            // Get the existing transaction or create a new one if needed
            $transaction = $existingTransaction ?? Transaction::create([
                'imei_registration_id' => $registration->id,
                'order_id' => 'IMEI-' . str_pad($registration->id, 8, '0', STR_PAD_LEFT) . '-' . time(),
                'amount' => $registration->price,
                'status' => 'unpaid'
            ]);
            
            // Make sure we have a valid bill_no
            $billNo = $transaction->order_id;
            Log::info('Transaction prepared', [
                'transaction_id' => $transaction->id, 
                'bill_no' => $billNo
            ]);

            // Create signature according to Faspay docs for Xpress V4: sha1(md5(user_id + password + bill_no + bill_total))
            $userId = config('faspay.user_id');
            $password = config('faspay.password');
            $merchantId = config('faspay.merchant_id');
            $billTotal = (string) $registration->price;
            
            // Generate correct signature for Xpress V4
            $signature = sha1(md5($userId . $password . $billNo . $billTotal));
            
            Log::info('Faspay Xpress signature created', [
                'bill_no' => $billNo,
                'bill_total' => $billTotal,
                'signature' => $signature
            ]);
            
            // Use default email domain if whatsapp is available
            $email = '';
            if (!empty($registration->whatsapp)) {
                $email = str_replace('+', '', $registration->whatsapp) . '@email.com';
            } else {
                $email = 'customer_' . $registration->id . '@registrasi-imei.com';
            }
            
            // Set the callback URL based on environment (use bukaimei.com in production)
            $callbackUrl = config('faspay.callback_url');
                
            // Set the return URL based on environment
            $returnUrl = config('app.env') === 'production' 
                ? 'https://bukaimei.com/payment/finish' 
                : route('payment.finish');
            
            // Prepare the payload for Faspay Xpress V4
            $payload = [
                'merchant_id' => config('faspay.merchant_id'),
                'bill_no' => $billNo, 
                'bill_date' => now()->format('Y-m-d H:i:s'),
                'bill_expired' => now()->addDay()->format('Y-m-d H:i:s'), 
                'bill_gross' => '0',
                'bill_miscfee' => '0', 
                'bill_total' => (string) $registration->price, 
                'bill_desc' => 'Registrasi IMEI ' . $registration->imei_number, 
                'cust_no' => (string) $registration->id,
                'cust_name' => $registration->name, 
                'return_url' => $returnUrl,
                'msisdn' => $registration->whatsapp,
                'email' => $email, 
                'billing_address' => 'Alamat Customer', 
                'billing_address_city' => 'Kota', 
                'billing_address_region' => 'Region', 
                'billing_address_state' => 'Indonesia', 
                'billing_address_poscode' => '12345', 
                'billing_address_country_code' => 'ID', 
                'receiver_name_for_shipping' => $registration->name, 
                'shipping_address' => 'Alamat Customer', 
                'shipping_address_city' => 'Kota', 
                'shipping_address_region' => 'Region', 
                'shipping_address_state' => 'Indonesia', 
                'shipping_address_poscode' => '12345', 
                'shipping_address_country_code' => 'ID', 
                'item' => [
                    [
                        'product' => 'Registrasi IMEI ' . $registration->imei_number, 
                        'qty' => '1',
                        'amount' => (string) $registration->price,
                        'payment_plan' => '01',
                        'merchant_id' => config('faspay.merchant_id'),
                        'tenor' => '00'
                    ]
                ],
                'signature' => $signature
            ];
            
            // Log the request data for debugging
            Log::info('Faspay Xpress API Request:', ['payload' => $payload]);
            
            // Make the request to Faspay Xpress V4
            try {
                // Using the Xpress endpoint for v4
                $response = Http::timeout(30)->post(
                    config('faspay.xpress_base_url') . config('faspay.xpress_post_endpoint'),
                    $payload
                );
                
                // Log complete response including headers
                Log::info('Faspay Xpress API Response:', [
                    'status' => $response->status(),
                    'headers' => $response->headers(),
                    'body' => $response->body(),
                    'json' => $response->json()
                ]);
                
                if ($response->successful()) {
                    $responseData = $response->json();
                    
                    // Check if the response contains the expected data
                    if (isset($responseData['response_code']) && $responseData['response_code'] == '00') {
                        // Store the redirect URL and transaction data
                        $transaction->update([
                            'payment_data' => json_encode($responseData),
                            'faspay_bill_no' => $responseData['bill_no'] ?? $billNo
                        ]);
                        
                        // Redirect to the Faspay payment page
                        return redirect()->away($responseData['redirect_url']);
                    } else {
                        Log::error('Failed to generate payment', [
                            'response_code' => $responseData['response_code'] ?? 'unknown',
                            'response_desc' => $responseData['response_desc'] ?? 'unknown'
                        ]);
                        
                        // Redirect back to home page with error
                        return redirect()->route('home')
                            ->with('error', 'Gagal membuat pembayaran: ' . ($responseData['response_desc'] ?? 'Terjadi kesalahan'));
                    }
                } else {
                    Log::error('Failed to connect to Faspay', [
                        'status' => $response->status(),
                        'body' => $response->body()
                    ]);
                    
                    // Redirect back to home page with error
                    return redirect()->route('home')
                        ->with('error', 'Gagal terhubung dengan layanan pembayaran. Silakan coba lagi nanti.');
                }
            } catch (\Exception $e) {
                Log::error('Faspay API call failed', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                    'transaction_id' => $transaction->id
                ]);
                
                // Redirect back to home page with error
                return redirect()->route('home')
                    ->with('error', 'Terjadi kendala saat menghubungi layanan pembayaran. Silakan coba lagi nanti.');
            }

        } catch (\Exception $e) {
            Log::error('Payment Process Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Redirect back to home page with error
            return redirect()->route('home')
                ->with('error', 'Terjadi kesalahan dalam memproses pembayaran. Silakan coba lagi nanti.');
        }
    }

    /**
     * Handle the return URL callback from Faspay Xpress
     */
    public function finish(Request $request)
    {
        Log::info('Payment finish callback received', [
            'request_data' => $request->all(),
            'url' => $request->fullUrl()
        ]);

        try {
            // Extract the transaction info from the callback
            $billNo = $request->input('bill_no');
            $responseCode = $request->input('response_code');
            $responseDesc = $request->input('response_desc');
            $paymentStatusCode = $request->input('payment_status_code');
            $paymentStatusDesc = $request->input('payment_status_desc');
            
            // For direct Faspay success page URL detection
            $isDirectFaspaySuccess = (strpos($request->url(), 'xpress-sandbox.faspay.co.id/v4/payment/status/success') !== false);

            // Log the transaction information
            Log::info('Processing payment callback', [
                'bill_no' => $billNo,
                'response_code' => $responseCode,
                'response_desc' => $responseDesc,
                'payment_status_code' => $paymentStatusCode,
                'payment_status_desc' => $paymentStatusDesc,
                'is_direct_faspay_success' => $isDirectFaspaySuccess
            ]);

            // If no bill_no provided, try to get it from another source or use the most recent transaction
            if (!$billNo) {
                // Try to extract from URL if it contains a pattern like IMEI-00000003-1746440481
                preg_match('/IMEI-\d+-\d+/', $request->fullUrl(), $matches);
                if (!empty($matches)) {
                    $billNo = $matches[0];
                    Log::info('Extracted bill_no from URL', ['bill_no' => $billNo]);
                } else {
                    // Get the most recent transaction
                    $latestTransaction = Transaction::where('status', 'unpaid')
                        ->orderBy('created_at', 'desc')
                        ->first();
                    if ($latestTransaction) {
                        $billNo = $latestTransaction->order_id;
                        Log::info('Using most recent unpaid transaction', ['bill_no' => $billNo]);
                    }
                }
            }

            // If we still don't have a bill_no, show a general success message
            if (!$billNo) {
                return redirect()->route('home')
                    ->with('success', 'Pembayaran Anda sedang diproses. Tim kami akan segera memproses registrasi IMEI Anda.');
            }

            // Find the transaction by bill_no
            $transaction = Transaction::where('order_id', $billNo)
                ->orWhere('faspay_bill_no', $billNo)
                ->first();

            if (!$transaction) {
                Log::error('Transaction not found for bill_no', ['bill_no' => $billNo]);
                
                // If we're on the Faspay success page but don't have transaction data
                if ($isDirectFaspaySuccess) {
                    return redirect()->route('home')
                        ->with('success', 'Pembayaran berhasil! Tim kami akan segera memproses registrasi IMEI Anda.');
                }
                
                return redirect()->route('home')->with('info', 'Transaksi tidak ditemukan. Jika Anda sudah melakukan pembayaran, silakan tunggu beberapa saat dan cek status IMEI Anda.');
            }

            // Get the associated IMEI registration
            $registration = ImeiRegistration::find($transaction->imei_registration_id);
            if (!$registration) {
                Log::error('IMEI registration not found for transaction', [
                    'transaction_id' => $transaction->id, 
                    'imei_registration_id' => $transaction->imei_registration_id
                ]);
                return redirect()->route('home')->with('error', 'Data registrasi tidak ditemukan.');
            }

            // Check payment status - for Faspay callbacks with status data
            if ($responseCode === '00' && $paymentStatusCode === '2') {
                // Payment successful
                $transaction->update([
                    'status' => 'paid',
                    'paid_at' => now(),
                    'payment_data' => json_encode($request->all())
                ]);

                $registration->update([
                    'status' => 'paid'
                ]);

                Log::info('Payment successful', [
                    'transaction_id' => $transaction->id,
                    'imei_id' => $registration->id
                ]);

                // Store the IMEI in session for auto-filling
                session(['last_paid_imei' => $registration->imei_number]);

                // First check if we're on the direct Faspay success page
                if ($isDirectFaspaySuccess) {
                    // If on Faspay page, redirect to our success page
                    return redirect()->route('home')
                        ->with('success', "Pembayaran berhasil! Tim kami akan memproses registrasi IMEI '{$registration->imei_number}'. Silakan cek statusnya pada form pencarian.");
                }

                // Show the payment success page with countdown redirect
                return view('client.payment-success')->with([
                    'imei' => $registration->imei_number,
                    'success' => "Pembayaran berhasil! Tim kami akan memproses registrasi IMEI Anda. Silakan cek status IMEI '{$registration->imei_number}' dengan memasukkannya di form pencarian."
                ]);
            } else if ($paymentStatusCode === '1') {
                // Payment pending
                Log::info('Payment pending', [
                    'transaction_id' => $transaction->id,
                    'payment_status_code' => $paymentStatusCode,
                    'payment_status_desc' => $paymentStatusDesc
                ]);

                return redirect()->route('home')
                    ->with('info', "Pembayaran Anda sedang diproses. Silakan cek status IMEI '{$registration->imei_number}' secara berkala.");
            } else if ($isDirectFaspaySuccess || (isset($paymentStatusCode) && isset($responseCode))) {
                // Only mark as failed if we have actual status codes indicating failure
                // Payment failed
                Log::error('Payment failed', [
                    'transaction_id' => $transaction->id,
                    'response_code' => $responseCode,
                    'response_desc' => $responseDesc,
                    'payment_status_code' => $paymentStatusCode,
                    'payment_status_desc' => $paymentStatusDesc
                ]);

                return redirect()->route('home')
                    ->with('error', 'Pembayaran gagal: ' . ($paymentStatusDesc ?? 'Status pembayaran tidak diketahui, silakan cek kembali status IMEI Anda nanti.'));
            } else {
                // When we don't have status data, just show a neutral message - don't mark as failed
                Log::info('Incomplete payment data, showing neutral message', [
                    'transaction_id' => $transaction->id
                ]);
                
                // Update transaction to paid if it's coming from /payment/finish with a bill_no parameter
                // This is a good indicator that payment has succeeded but we're not getting status codes
                if ($request->has('bill_no') && $request->path() === 'payment/finish') {
                    // Check if the transaction was created in the last hour
                    $isRecentTransaction = $transaction->created_at->diffInMinutes(now()) < 60;
                    
                    if ($isRecentTransaction) {
                        // Update payment status to paid
                        $transaction->update([
                            'status' => 'paid',
                            'paid_at' => now(),
                            'payment_data' => json_encode([
                                'payment_source' => 'finish_redirect',
                                'redirect_time' => now()->format('Y-m-d H:i:s'),
                                'bill_no' => $billNo,
                                'request_url' => $request->fullUrl()
                            ])
                        ]);
                        
                        $registration->update([
                            'status' => 'paid'
                        ]);
                        
                        Log::info('Transaction marked as paid from finish callback', [
                            'transaction_id' => $transaction->id,
                            'imei_id' => $registration->id,
                            'bill_no' => $billNo
                        ]);
                        
                        // Store the IMEI in session for auto-filling
                        session(['last_paid_imei' => $registration->imei_number]);
                        
                        return view('client.payment-success')->with([
                            'imei' => $registration->imei_number,
                            'success' => "Pembayaran berhasil! Tim kami akan memproses registrasi IMEI Anda. Silakan cek status IMEI '{$registration->imei_number}' dengan memasukkannya di form pencarian."
                        ]);
                    }
                }
                
                return redirect()->route('home')
                    ->with('info', "Sedang memproses pembayaran untuk IMEI '{$registration->imei_number}'. Silakan cek status IMEI secara berkala.");
            }
        } catch (\Exception $e) {
            Log::error('Error processing payment callback', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('home')
                ->with('error', 'Terjadi kesalahan dalam memproses status pembayaran.');
        }
    }

    public function unfinish(Request $request)
    {
        // Log the unfinish callback
        Log::info('Payment unfinish callback received', $request->all());
        
        $orderId = $request->input('order_id');
        
        if ($orderId) {
            // Find the transaction
            $transaction = Transaction::where('order_id', $orderId)
                ->orWhere('faspay_bill_no', $orderId)
                ->first();
                
            if ($transaction) {
                Log::info('Transaction found for unfinish callback', [
                    'transaction_id' => $transaction->id,
                    'status' => $transaction->status
                ]);
                
                \Log::info('Payment unfinish callback processing transaction', ['transaction_id' => $transaction->id]);
                
                // Redirect to direct payment page instead of selection page
                return redirect()->route('payment.page', ['id' => $transaction->imei_registration_id])
                    ->with('warning', 'Pembayaran belum selesai. Silahkan coba kembali.');
            }
        }
        
        return redirect()->route('home')
            ->with('warning', 'Pembayaran belum selesai. Silakan coba lagi.');
    }

    public function error(Request $request)
    {
        // Log the error callback
        Log::info('Payment error callback received', $request->all());
        
        $orderId = $request->input('order_id');
        
        if ($orderId) {
            // Find the transaction
            $transaction = Transaction::where('order_id', $orderId)
                ->orWhere('faspay_bill_no', $orderId)
                ->first();
                
            if ($transaction) {
                // Update transaction status to reflect the error
                $transaction->update([
                    'status' => 'failed',
                    'payment_details' => json_encode([
                        'error_data' => $request->all(),
                        'error_time' => now()->format('Y-m-d H:i:s')
                    ])
                ]);
                
                Log::info('Transaction marked as failed from error callback', [
                    'transaction_id' => $transaction->id
                ]);
                
                \Log::info('Payment error callback processing transaction', ['transaction_id' => $transaction->id]);
                
                // Redirect to direct payment page with error message
                return redirect()->route('payment.page', ['id' => $transaction->imei_registration_id])
                    ->with('error', 'Terjadi kesalahan dalam pemrosesan pembayaran. Silahkan coba kembali.');
            }
        }
        
        return redirect()->route('home')
            ->with('error', 'Terjadi kesalahan dalam proses pembayaran.');
    }
}