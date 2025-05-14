<?php

namespace App\Http\Controllers;

use App\Models\ImeiRegistration;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentSelectionController extends Controller
{
    /**
     * Show the payment method selection page
     *
     * @param int $id
     * @return \Illuminate\View\View
     */
    public function showPaymentOptions($id)
    {
        try {
            $registration = ImeiRegistration::findOrFail($id);
            
            // Check if status already paid or active, no need for payment again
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
            
            return view('client.payment-selection', compact('registration'));
            
        } catch (\Exception $e) {
            Log::error('Payment Selection Error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Terjadi kesalahan dalam memproses pemilihan pembayaran: ' . $e->getMessage());
        }
    }
}