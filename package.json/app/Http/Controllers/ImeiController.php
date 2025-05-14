<?php

namespace App\Http\Controllers;

use App\Models\ImeiRegistration;
use App\Models\MasterPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;

class ImeiController extends Controller
{
    public function index(Request $request)
    {
        // Check if IMEI is passed in the query string (from auto-redirect)
        if ($request->has('imei')) {
            $imei = $request->input('imei');
            // Store in session for checking
            session(['last_paid_imei' => $imei]);
            
            \Log::info('Auto-redirect with IMEI', ['imei' => $imei]);
        }
        
        // Tampilkan halaman utama dengan form cek IMEI
        return view('client.home');
    }

    public function checkImei(Request $request)
    {
        \Log::info('IMEI Check Request received', [
            'imei' => $request->imei,
            'ip' => $request->ip(),
            'user_agent' => $request->header('User-Agent')
        ]);

        $request->validate([
            'imei' => 'required|string|min:15|max:16'
        ], [
            'imei.required' => 'Nomor IMEI wajib diisi',
            'imei.min' => 'Nomor IMEI minimal 15 digit',
            'imei.max' => 'Nomor IMEI maksimal 16 digit'
        ]);

        \Log::info('Looking up IMEI in database', ['imei' => $request->imei]);
        
        try {
            $imei = ImeiRegistration::where('imei_number', $request->imei)->first();
            
            \Log::info('IMEI database lookup result', [
                'found' => !!$imei,
                'imei_data' => $imei
            ]);

            if ($imei) {
                // Check if IMEI is expired but still marked as active
                if ($imei->status === 'active' && $imei->expired_at && now()->gt($imei->expired_at)) {
                    \Log::info('Expired IMEI detected during check', [
                        'imei' => $imei->imei_number,
                        'expired_at' => $imei->expired_at,
                        'current_time' => now()->toDateTimeString()
                    ]);
                    
                    // Update the status to unpaid
                    $imei->update([
                        'status' => 'unpaid',
                        'activated_at' => null,
                        'expired_at' => null
                    ]);
                    
                    // Update response with new status
                    $response = [
                        'exists' => true,
                        'status' => 'unpaid',
                        'expired_at' => null,
                        'was_expired' => true,
                        'imei_id' => $imei->id
                    ];
                } else {
                    // Get the latest transaction for this IMEI
                    $latestTransaction = Transaction::where('imei_registration_id', $imei->id)
                        ->orderBy('created_at', 'desc')
                        ->first();
                    
                    // Get payment details if available
                    $paymentDetails = $latestTransaction ? [
                        'transaction_id' => $latestTransaction->id,
                        'transaction_status' => $latestTransaction->status,
                        'paid_at' => $latestTransaction->paid_at,
                        'amount' => $latestTransaction->amount
                    ] : null;
                    
                    // IMEI sudah terdaftar, tampilkan statusnya
                    $response = [
                        'exists' => true,
                        'status' => $imei->status,
                        'expired_at' => $imei->expired_at,
                        'imei_id' => $imei->id,
                        'payment_details' => $paymentDetails,
                        'created_at' => $imei->created_at->format('Y-m-d H:i:s'),
                        'updated_at' => $imei->updated_at->format('Y-m-d H:i:s')
                    ];
                }
                
                \Log::info('IMEI found response', $response);
                return response()->json($response);
            }

            // IMEI belum terdaftar
            \Log::info('IMEI not found response', ['exists' => false]);
            return response()->json([
                'exists' => false
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in checkImei method', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'imei' => $request->imei
            ]);
            
            return response()->json([
                'exists' => false,
                'error' => 'An error occurred while checking IMEI'
            ], 500);
        }
    }

    public function showRegistrationForm($imei)
    {
        // Cek apakah IMEI sudah terdaftar untuk mencegah duplikasi
        if (ImeiRegistration::where('imei_number', $imei)->exists()) {
            return redirect()->route('home')
                           ->with('error', 'IMEI sudah terdaftar');
        }

        // Ambil harga aktif dari master_prices
        $masterPrice = MasterPrice::where('is_active', true)->first();
        
        // Log untuk membantu debugging harga
        \Log::info('Price Data:', [
            'master_price' => $masterPrice,
            'final_price' => $masterPrice ? $masterPrice->price : 0
        ]);

        $price = $masterPrice ? $masterPrice->price : 0;

        // Kirim data ke view
        return view('client.register', compact('imei', 'price'));
    }
        


    public function register(Request $request)
    {
        \Log::info('IMEI Registration Request started', [
            'imei' => $request->imei_number,
            'name' => $request->name,
            'whatsapp' => $request->whatsapp,
            'has_screenshot' => $request->hasFile('screenshot')
        ]);

        $request->validate([
            'imei_number' => 'required|string|min:15|max:16|unique:imei_registrations',
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'screenshot' => 'nullable|image|mimes:jpeg,png|max:5120'
        ], [
            'imei_number.required' => 'Nomor IMEI wajib diisi',
            'imei_number.min' => 'Nomor IMEI minimal 15 digit',
            'imei_number.max' => 'Nomor IMEI maksimal 16 digit',
            'imei_number.unique' => 'Nomor IMEI sudah terdaftar',
            'name.required' => 'Nama lengkap wajib diisi',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi',
            'screenshot.image' => 'File harus berupa gambar',
            'screenshot.mimes' => 'Format gambar harus jpeg atau png',
            'screenshot.max' => 'Ukuran file maksimal 5MB'
        ]);

        DB::beginTransaction();
        
        try {
            // Format nomor WhatsApp: tambahkan 62 di depan dan hapus 0 jika ada
            $whatsappNumber = '62' . ltrim($request->whatsapp, '0');
            \Log::info('Formatted WhatsApp number', ['original' => $request->whatsapp, 'formatted' => $whatsappNumber]);

            // Handle file upload
            $imagePath = 'no-image.jpg'; // Default value when no screenshot is uploaded
            if ($request->hasFile('screenshot')) {
                \Log::info('Processing screenshot upload');
                $image = $request->file('screenshot');
                $imageName = time() . '_' . $image->getClientOriginalName();
                // Simpan file dengan nama yang unik
                $path = $request->file('screenshot')->storeAs(
                    'public/images',
                    $imageName
                );
                $imagePath = 'images/' . $imageName;
                \Log::info('Screenshot stored successfully', ['path' => $imagePath]);
            } else {
                \Log::info('No screenshot uploaded, using default value');
            }

            // Ambil harga aktif dengan pengecekan yang lebih baik
            $masterPrice = MasterPrice::where('is_active', true)->first();
            if (!$masterPrice) {
                \Log::error('No active price configured in master_prices table');
                throw new \Exception('Harga belum diatur oleh admin');
            }
            $price = $masterPrice->price;
            \Log::info('Retrieved active price', ['price' => $price]);

            // Buat registrasi IMEI dengan data yang sudah diformat
            \Log::info('Creating IMEI registration entry', [
                'imei' => $request->imei_number,
                'price' => $price
            ]);
            
            $registration = ImeiRegistration::create([
                'imei_number' => $request->imei_number,
                'name' => $request->name,
                'whatsapp' => $whatsappNumber, // Gunakan nomor yang sudah diformat
                'screenshot_path' => $imagePath,
                'price' => $price,
                'status' => 'unpaid'
            ]);
            
            \Log::info('IMEI registration created successfully', ['registration_id' => $registration->id]);

            // Create bill_no for Faspay
            $billNo = 'IMEI-' . str_pad($registration->id, 8, '0', STR_PAD_LEFT) . '-' . time();
            \Log::info('Creating transaction', ['bill_no' => $billNo]);
            
            // Create a transaction record
            $transaction = Transaction::create([
                'imei_registration_id' => $registration->id,
                'order_id' => $billNo,
                'amount' => $price,
                'status' => 'unpaid'
            ]);
            
            \Log::info('Transaction created successfully', ['transaction_id' => $transaction->id]);
            
            DB::commit();
            
            // Redirect to payment process directly instead of payment selection
            return redirect()->route('payment.page', ['id' => $registration->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            
            // Log error dengan detail yang lebih lengkap
            \Log::error('Registration error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->except(['screenshot'])
            ]);

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }
}