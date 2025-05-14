<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;

class TestFaspayCallback extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'faspay:test-callback {bill_no} {--response_code=00} {--url=} {--method=post}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Faspay callback handler by simulating a callback request';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $billNo = $this->argument('bill_no');
        $responseCode = $this->option('response_code');
        $callbackUrl = $this->option('url') ?: config('faspay.callback_url');
        $method = strtolower($this->option('method'));
        
        $this->info("Testing Faspay callback for bill_no: $billNo");
        $this->info("Using callback URL: $callbackUrl");
        $this->info("HTTP method: " . strtoupper($method));
        
        // Add option to use standard Faspay format instead of Xpress V4
        $useStandardFormat = $this->choice(
            'Which Faspay format would you like to use?',
            ['xpress_v4', 'standard_faspay'],
            0
        ) === 'standard_faspay';
        
        if ($useStandardFormat) {
            // Standard Faspay callback format
            $callbackData = [
                'request' => 'Payment Notification',
                'trx_id' => 'TEST-TRX-' . time(),
                'merchant_id' => config('faspay.merchant_id'),
                'merchant' => config('faspay.merchant_name', 'Buka IMEI'),
                'bill_no' => $billNo,
                'payment_reff' => '123456',
                'payment_date' => now()->format('Y-m-d H:i:s'),
                'payment_status_code' => '2', // 2 = payment success
                'payment_status_desc' => 'Payment Success',
                'bill_total' => '150000',
                'payment_total' => '150000',
                'payment_channel_uid' => '402',
                'payment_channel' => 'Permata',
                'signature' => sha1(md5(config('faspay.user_id') . config('faspay.password') . $billNo . '2'))
            ];
            
            $this->info("Using standard Faspay format with payment_status_code = 2");
        } else {
            // Xpress V4 format (default)
            $callbackData = [
                'bill_no' => $billNo,
                'merchant_id' => config('faspay.merchant_id'),
                'merchant' => config('faspay.merchant_name', 'Buka IMEI'),
                'response_code' => $responseCode,
                'response_desc' => $responseCode === '00' ? 'Sukses' : 'Failed',
                'redirect_url' => 'https://shorturl-sandbox.faspay.co.id/TestCallback'
            ];
            
            $this->info("Using Faspay Xpress V4 format with response_code = {$responseCode}");
        }
        
        $this->line("Sending callback data: " . json_encode($callbackData, JSON_PRETTY_PRINT));
        
        try {
            $response = null;
            
            // Make the request based on the selected method
            if ($method === 'get') {
                // For GET requests, append the parameters to the URL
                $response = Http::timeout(30)->get($callbackUrl . '?' . http_build_query($callbackData));
                $this->info("GET request sent to: " . $callbackUrl . '?' . http_build_query($callbackData));
            } else {
                // For POST requests
                $response = Http::timeout(30)->post($callbackUrl, $callbackData);
            }
            
            $this->info("Response status: " . $response->status());
            $this->info("Response body: " . $response->body());
            
            // Log the response
            Log::info('Faspay callback test response', [
                'status' => $response->status(),
                'body' => $response->body(),
                'data' => $response->json()
            ]);
            
            // Check if the transaction status was updated
            if ($billNo) {
                $transaction = Transaction::where('order_id', $billNo)
                    ->orWhere('faspay_bill_no', $billNo)
                    ->first();
                    
                if ($transaction) {
                    $this->info("Transaction status: " . $transaction->status);
                    $this->info("Transaction paid_at: " . ($transaction->paid_at ?? 'null'));
                    
                    if ($transaction->imeiRegistration) {
                        $this->info("IMEI Registration status: " . $transaction->imeiRegistration->status);
                        $this->info("IMEI Registration paid_at: " . ($transaction->imeiRegistration->paid_at ?? 'null'));
                    }
                }
            }
            
            $this->info('Test completed. Check your logs for more information.');
            return 0;
        } catch (\Exception $e) {
            $this->error("Error: " . $e->getMessage());
            Log::error('Faspay callback test error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
} 