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
        // Drop existing transactions table if it exists
        Schema::dropIfExists('transactions');

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('imei_registration_id')->constrained()->onDelete('cascade');
            $table->string('order_id')->unique();
            $table->string('faspay_trx_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('faspay_bill_no')->nullable();
            $table->string('faspay_payment_channel')->nullable();
            $table->string('payment_type')->nullable();
            $table->enum('status', [
                'unpaid',   // Belum dibayar
                'paid',     // Sudah dibayar
                'failed',   // Gagal
                'expired'   // Kadaluarsa
            ])->default('unpaid');
            $table->json('payment_data')->nullable();
            $table->timestamp('paid_at')->nullable();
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
        Schema::dropIfExists('transactions');
    }
}; 