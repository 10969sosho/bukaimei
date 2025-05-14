<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'imei_registration_id',
        'order_id',
        'faspay_trx_id',
        'amount',
        'faspay_bill_no',
        'faspay_payment_channel',
        'payment_type',
        'status',
        'payment_data',
        'paid_at'
    ];

    protected $casts = [
        'payment_data' => 'array',
        'amount' => 'decimal:2',
        'paid_at' => 'datetime'
    ];

    /**
     * Get the IMEI registration that this transaction belongs to
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function imeiRegistration()
    {
        return $this->belongsTo(ImeiRegistration::class);
    }

    /**
     * Get the human-readable label for the status
     *
     * @return string
     */
    public function getStatusLabelAttribute()
    {
        return [
            'unpaid' => 'Belum Dibayar',
            'paid' => 'Sudah Dibayar',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa'
        ][$this->status] ?? $this->status;
    }

    /**
     * Get the color for the status badge
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        return [
            'unpaid' => 'warning',
            'paid' => 'success',
            'failed' => 'danger',
            'expired' => 'secondary'
        ][$this->status] ?? 'info';
    }
}