<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop existing tables if they exist
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('imei_registrations');

        Schema::create('imei_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('imei_number', 20)->unique();
            $table->string('name');
            $table->string('whatsapp');
            $table->string('screenshot_path')->nullable();
            
            // Status dan pembayaran
            $table->enum('status', [
                'unpaid',     // Belum dibayar
                'paid',       // Sudah dibayar
                'processing', // Sedang diproses
                'active'      // IMEI aktif
            ])->default('unpaid');
            
            // Informasi pembayaran
            $table->decimal('price', 10, 2);
            $table->string('faspay_bill_no')->nullable();
            $table->string('faspay_payment_channel')->nullable();
            $table->string('faspay_va_number')->nullable();
            
            // Timestamps penting
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('imei_registrations');
    }
}; 