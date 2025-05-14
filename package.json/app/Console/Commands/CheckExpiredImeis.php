<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ImeiRegistration;
use Illuminate\Support\Facades\Log;

class CheckExpiredImeis extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'imei:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for expired IMEI registrations and update their status to "unpaid"';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Checking for expired IMEI registrations...');
        
        try {
            $now = now();
            $expiredImeis = ImeiRegistration::where('status', 'active')
                ->whereNotNull('expired_at')
                ->where('expired_at', '<', $now)
                ->get();
            
            $count = $expiredImeis->count();
            $this->info("Found {$count} expired IMEI registrations.");
            
            if ($count > 0) {
                foreach ($expiredImeis as $imei) {
                    $this->info("Processing IMEI: {$imei->imei_number} - Expired on: {$imei->expired_at}");
                    
                    // Update status to unpaid
                    $imei->update([
                        'status' => 'unpaid',
                        'activated_at' => null,
                        'expired_at' => null
                    ]);
                    
                    Log::info("IMEI expired and deactivated", [
                        'imei' => $imei->imei_number,
                        'expired_at' => $imei->getOriginal('expired_at'),
                        'current_time' => $now->toDateTimeString()
                    ]);
                }
                
                $this->info("Successfully updated {$count} expired IMEIs to 'unpaid' status.");
            }
            
        return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Error while checking expired IMEIs: {$e->getMessage()}");
            Log::error("Error in expired IMEIs check command", [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return Command::FAILURE;
        }
    }
}
