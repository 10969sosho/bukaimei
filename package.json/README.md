<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 2000 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel/)**
- **[OP.GG](https://op.gg)**
- **[WebReinvent](https://webreinvent.com/?utm_source=laravel&utm_medium=github&utm_campaign=patreon-sponsors)**
- **[Lendio](https://lendio.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Sistem Registrasi IMEI

Sistem untuk registrasi dan aktivasi IMEI perangkat dengan integrasi pembayaran Faspay.

## Fitur Utama

- Pendaftaran dan pengecekan IMEI
- Integrasi pembayaran dengan Faspay Virtual Account
- Panel admin untuk mengelola registrasi IMEI
- Pengecekan status IMEI dengan countdown masa aktif

## Integrasi Faspay

Sistem ini menggunakan Faspay Billing API untuk sistem pembayaran. Berikut konfigurasi yang digunakan:

### Konfigurasi Faspay

```php
// config/faspay.php
return [
    'merchant_id' => env('FASPAY_MERCHANT_ID', '36237'),
    'user_id' => env('FASPAY_USER_ID', 'bot36237'),
    'password' => env('FASPAY_PASSWORD', 'p@ssw0rd'),
    'is_production' => env('FASPAY_IS_PRODUCTION', false),
    'base_url' => env('FASPAY_BASE_URL', 'https://debit-sandbox.faspay.co.id'),
    'transaction_endpoint' => env('FASPAY_TRANSACTION_ENDPOINT', '/cvr/300011/10'),
    'payment_channels' => [
        'BCA_VA' => '402',
        'BNI_VA' => '801',
        'BRI_VA' => '802',
        'MANDIRI_VA' => '800',
        'PERMATA_VA' => '804',
    ],
];
```

### Alur Integrasi Pembayaran

1. **Pendaftaran IMEI** - User mendaftarkan IMEI dan data diri
2. **Pembuatan Virtual Account** - Sistem membuat VA melalui Faspay API
3. **Pembayaran** - User melakukan pembayaran melalui Virtual Account
4. **Callback** - Faspay mengirimkan callback ke endpoint `/faspay/callback`
5. **Aktivasi** - Sistem mengaktifkan IMEI setelah pembayaran sukses

### Endpoint Faspay

- **Transaction** - `https://debit-sandbox.faspay.co.id/cvr/300011/10`
- **Callback URL** - `https://yourdomain.com/faspay/callback`

## Installasi

1. Clone repositori
2. Jalankan `composer install`
3. Salin `.env.example` ke `.env` dan sesuaikan konfigurasi
4. Jalankan `php artisan key:generate`
5. Migrasi database dengan `php artisan migrate:fresh`
6. Jalankan `php artisan serve`

## Kebutuhan Sistem

- PHP 8.1 atau lebih tinggi
- Laravel 10.x
- MySQL 5.7 atau lebih tinggi
- Composer

## Struktur Database

**Tabel imei_registrations**
- id, imei_number, name, whatsapp, screenshot_path
- status (unpaid, paid, processing, active)
- price, faspay_bill_no, faspay_payment_channel, faspay_va_number
- paid_at, activated_at, expired_at, timestamps

**Tabel transactions**
- id, imei_registration_id, order_id, amount
- faspay_bill_no, faspay_payment_channel
- payment_type, status, payment_data, timestamps
