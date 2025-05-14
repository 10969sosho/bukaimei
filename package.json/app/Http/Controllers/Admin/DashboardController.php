<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ImeiRegistration;
use App\Models\MasterPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;  // Tambahkan import ini


class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard utama admin
     */
    public function index()
    {
        $statistics = [
            'total_registrations' => ImeiRegistration::count(),
            'pending_payment' => ImeiRegistration::where('status', 'unpaid')->count(),
            'processing' => ImeiRegistration::where('status', 'processing')->count(),
            'active' => ImeiRegistration::where('status', 'active')->count(),
        ];
    
        // Sesuaikan path view sesuai struktur folder
        return view('admin.dashboard.index', [
            'statistics' => $statistics,
            // Tambahkan data recent registrations jika diperlukan
            'recentRegistrations' => ImeiRegistration::latest()->take(10)->get()
        ]);
    }

    /**
     * Menampilkan halaman pendaftaran yang belum/sudah dibayar
     */
    public function pending()
    {
        $registrations = ImeiRegistration::whereIn('status', ['unpaid', 'paid'])
                                       ->latest()
                                       ->get();

        return view('admin.dashboard.page1', compact('registrations'));
    }

    /**
     * Menampilkan halaman IMEI yang sedang diproses
     */
    public function processing()
    {
        $registrations = ImeiRegistration::where('status', 'processing')
                                       ->latest()
                                       ->get();

        return view('admin.dashboard.page2', compact('registrations'));
    }

    /**
     * Menampilkan halaman IMEI yang sudah aktif
     */
    public function active()
    {
        // Check for expired IMEIs and update their status before displaying
        $expiredCount = 0;
        try {
            $expiredRegistrations = ImeiRegistration::where('status', 'active')
                ->whereNotNull('expired_at')
                ->where('expired_at', '<', now())
                ->get();

            foreach ($expiredRegistrations as $registration) {
                $registration->update([
                    'status' => 'unpaid',
                    'activated_at' => null,
                    'expired_at' => null
                ]);
                $expiredCount++;
            }

            if ($expiredCount > 0) {
                Log::info("Updated $expiredCount expired IMEIs to unpaid status");
            }
        } catch (\Exception $e) {
            Log::error('Error checking expired IMEIs in active page: ' . $e->getMessage());
        }

        // Get active registrations (after expired ones are updated)
        $registrations = ImeiRegistration::where('status', 'active')
                                       ->latest()
                                       ->get();

        return view('admin.dashboard.page3', compact('registrations', 'expiredCount'));
    }

    /**
     * Menampilkan halaman pengaturan
     */
    public function settings()
    {
        // Mengambil harga yang sedang aktif
        $currentPrice = MasterPrice::where('is_active', true)->first();
        
        // Mengambil riwayat perubahan harga, diurutkan dari yang terbaru
        $priceHistory = MasterPrice::orderBy('created_at', 'desc')->get();
        
        // Mengirim data ke view
        return view('admin.dashboard.settings', compact('currentPrice', 'priceHistory'));
    }

    // Method untuk memperbarui harga
    public function updatePrice(Request $request)
    {
        // Validasi input
        $request->validate([
            'price' => 'required|numeric|min:0'
        ], [
            'price.required' => 'Harga harus diisi',
            'price.numeric' => 'Harga harus berupa angka',
            'price.min' => 'Harga tidak boleh negatif'
        ]);

        try {
            // Mulai transaksi database
            DB::beginTransaction();

            // Nonaktifkan semua harga yang ada
            MasterPrice::query()->update(['is_active' => false]);

            // Buat record harga baru yang aktif
            MasterPrice::create([
                'price' => $request->price,
                'is_active' => true
            ]);

            // Commit transaksi jika semua berhasil
            DB::commit();

            // Redirect dengan pesan sukses
            return redirect()->route('admin.settings')
                           ->with('success', 'Harga berhasil diperbarui menjadi Rp ' . 
                                           number_format($request->price, 0, ',', '.'));

        } catch (\Exception $e) {
            // Rollback transaksi jika terjadi error
            DB::rollBack();

            // Log error untuk debugging
            \Log::error('Price Update Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Redirect dengan pesan error
            return redirect()->route('admin.settings')
                           ->with('error', 'Terjadi kesalahan saat memperbarui harga: ' . 
                                         $e->getMessage());
        }
    }

    /**
     * Update status IMEI
     */
    public function updateStatus(Request $request)
    {
        $request->validate([
            'imei_id' => 'required|exists:imei_registrations,id',
            'status' => 'required|in:processing'
        ]);

        $registration = ImeiRegistration::findOrFail($request->imei_id);
        $registration->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status berhasil diperbarui');
    }

    /**
     * Aktivasi IMEI
     */
    public function activateImei(Request $request)
    {
        $request->validate([
            'imei_id' => 'required|exists:imei_registrations,id'
        ]);

        $registration = ImeiRegistration::findOrFail($request->imei_id);
        $registration->update([
            'status' => 'active',
            'activated_at' => now(),
            'expired_at' => now()->addMonths(3)
        ]);

        return back()->with('success', 'IMEI berhasil diaktifkan');
    }

    /**
     * Update status to paid
     */
    public function markAsPaid(Request $request)
    {
        $request->validate([
            'imei_id' => 'required|exists:imei_registrations,id'
        ]);

        $registration = ImeiRegistration::findOrFail($request->imei_id);
        
        // Only update if currently unpaid
        if ($registration->status === 'unpaid') {
            $registration->update([
                'status' => 'paid',
                'paid_at' => now()
            ]);
            
            // Also update related transaction if exists
            if ($registration->transactions()->exists()) {
                $registration->transactions()->update([
                    'status' => 'paid'
                ]);
            }
            
            return back()->with('success', 'Status pembayaran berhasil diubah menjadi Sudah Dibayar');
        }
        
        return back()->with('error', 'Status tidak dapat diubah karena bukan Belum Dibayar');
    }

    /**
     * Update harga pendaftaran
     */
   
}