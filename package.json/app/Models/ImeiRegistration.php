<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImeiRegistration extends Model
{
    protected $fillable = [
        'imei_number',
        'name',
        'whatsapp',
        'screenshot_path',
        'status',
        'price',
        'faspay_bill_no',
        'faspay_payment_channel',
        'faspay_va_number',
        'paid_at',
        'activated_at',
        'expired_at'
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'activated_at' => 'datetime',
        'expired_at' => 'datetime',
    ];

    /**
     * Get the color for the status badge
     *
     * @return string
     */
    public function getStatusColorAttribute()
    {
        return [
            'unpaid' => 'danger',
            'paid' => 'warning',
            'processing' => 'info',
            'active' => 'success'
        ][$this->status] ?? 'secondary';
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
            'processing' => 'Diproses',
            'active' => 'Aktif'
        ][$this->status] ?? $this->status;
    }

    /**
     * Get the URL for the screenshot
     *
     * @return string
     */
    public function getScreenshotUrlAttribute()
    {
        if ($this->screenshot_path) {
            if ($this->screenshot_path === 'no-image.jpg') {
                return asset('img/no-image.jpg');
            }
            return asset('storage/' . $this->screenshot_path);
        }
        return asset('img/no-image.jpg');
    }

    /**
     * Get all transactions for this IMEI registration
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    /**
     * Get the latest transaction for this IMEI registration
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function latestTransaction()
    {
        return $this->hasOne(Transaction::class)->latest();
    }
}