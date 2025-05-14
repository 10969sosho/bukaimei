<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        // Menambahkan endpoint payment/notification ke daftar pengecualian
        // Ini memungkinkan Midtrans mengirim notifikasi tanpa token CSRF
        'payment/notification',
        
        // Jika Anda menggunakan prefix di route, tambahkan prefix-nya
        // Contoh jika menggunakan prefix 'api':
        // 'api/payment/notification'
        '/check-imei',
        
        // Exclude Faspay callback URL from CSRF verification
        '/faspay/callback',
        '/payment/callback',
        '/payment/notif',
        'notif',
        'callback',
    ];
}