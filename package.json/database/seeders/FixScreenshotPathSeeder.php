<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixScreenshotPathSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Use direct SQL to alter the column without relying on doctrine/dbal
        $databaseName = config('database.connections.mysql.database');
        
        // Check if we're using MySQL
        if (config('database.default') === 'mysql') {
            // Get table structure information
            $columnInfo = DB::select("SHOW COLUMNS FROM imei_registrations WHERE Field = 'screenshot_path'");
            
            if (!empty($columnInfo) && !str_contains($columnInfo[0]->Null, 'YES')) {
                // Column exists and is NOT NULL, so make it nullable
                DB::statement('ALTER TABLE imei_registrations MODIFY screenshot_path VARCHAR(255) NULL');
                $this->command->info('Screenshot path column has been made nullable.');
            } else {
                $this->command->info('Screenshot path column is already nullable or does not exist.');
            }
            
            // For any NULL values, update to default no-image value
            DB::statement("UPDATE imei_registrations SET screenshot_path = 'no-image.jpg' WHERE screenshot_path IS NULL");
            $this->command->info('Updated any NULL screenshot_path values to default no-image.jpg');
        } else {
            $this->command->error('This seeder only supports MySQL database.');
        }
    }
}
