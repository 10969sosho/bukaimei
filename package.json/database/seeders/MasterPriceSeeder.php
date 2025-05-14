<?php

namespace Database\Seeders;

use App\Models\MasterPrice;
use Illuminate\Database\Seeder;

class MasterPriceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Deactivate all existing prices
        MasterPrice::query()->update(['is_active' => false]);
        
        // Create a new active price
        MasterPrice::create([
            'price' => 150000, // Default price: Rp 150.000
            'is_active' => true
        ]);
    }
}