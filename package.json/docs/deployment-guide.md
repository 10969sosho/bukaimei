# Deployment Guide untuk BukaImei.com

Dokumen ini berisi panduan untuk melakukan deployment aplikasi ke server bukaimei.com melalui SSH.

## Prasyarat

- Akses SSH ke server bukaimei.com
- Credential Git untuk mengakses repository proyek
- Akses ke dashboard cPanel atau control panel hosting (jika ada)
- Akses ke konfigurasi DNS untuk domain bukaimei.com

## Langkah-langkah Deployment

### 1. Koneksi SSH ke Server

```bash
ssh username@bukaimei.com
```

Masukkan password saat diminta.

### 2. Siapkan Direktori Web

```bash
# Arahkan ke direktori web
cd /var/www/bukaimei.com

# Backup aplikasi yang sudah ada (jika ada)
if [ -d "html" ]; then
    mv html html_backup_$(date +%Y%m%d)
fi

# Buat direktori baru
mkdir -p html
cd html
```

### 3. Clone Repository

```bash
# Clone repository project
git clone https://github.com/username/miko-revisi.git .
```

### 4. Konfigurasi Aplikasi

```bash
# Copy .env.example menjadi .env
cp .env.example .env

# Edit file .env sesuai dengan konfigurasi production
nano .env
```

Pastikan untuk mengatur konfigurasi berikut pada `.env`:

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://bukaimei.com

# Database settings
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=bukaimei_db
DB_USERNAME=bukaimei_user
DB_PASSWORD=password_yang_aman

# Faspay settings
FASPAY_IS_PRODUCTION=true
FASPAY_MERCHANT_ID=your_merchant_id
FASPAY_USER_ID=your_user_id
FASPAY_PASSWORD=your_password
FASPAY_MERCHANT_NAME="Registrasi IMEI"
```

### 5. Instalasi Dependensi dan Setup Aplikasi

```bash
# Instal composer dependencies
composer install --no-dev --optimize-autoloader

# Generate application key
php artisan key:generate

# Jalankan migrasi database
php artisan migrate

# Compile aset (jika menggunakan Laravel Mix)
npm install
npm run prod

# Cache konfigurasi untuk performa lebih baik
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permisi yang benar
chmod -R 755 .
chmod -R 777 storage bootstrap/cache
```

### 6. Konfigurasi Web Server (Nginx)

Buat atau edit file konfigurasi Nginx untuk domain bukaimei.com:

```bash
sudo nano /etc/nginx/sites-available/bukaimei.com
```

Isi dengan konfigurasi berikut:

```nginx
server {
    listen 80;
    server_name bukaimei.com www.bukaimei.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl;
    server_name bukaimei.com www.bukaimei.com;
    
    ssl_certificate /etc/letsencrypt/live/bukaimei.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/bukaimei.com/privkey.pem;
    
    root /var/www/bukaimei.com/html/public;
    index index.php index.html;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
    }
    
    location ~ /\.ht {
        deny all;
    }
    
    # Mengizinkan akses dari Faspay
    location /payment/callback {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location /payment/notif {
        try_files $uri $uri/ /index.php?$query_string;
    }
}
```

Aktifkan konfigurasi dan restart Nginx:

```bash
sudo ln -s /etc/nginx/sites-available/bukaimei.com /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 7. Pastikan Callback URL Dapat Diakses

Pastikan endpoint callback dapat diakses oleh Faspay:

- https://bukaimei.com/payment/callback
- https://bukaimei.com/payment/notif

Tes dengan mengirimkan request POST dummy ke endpoint tersebut.

### 8. Konfigurasi Faspay Merchant Dashboard

1. Login ke Faspay Merchant Dashboard
2. Navigasikan ke konfigurasi Notification URL
3. Daftarkan kedua URL berikut:
   - `https://bukaimei.com/payment/callback`
   - `https://bukaimei.com/payment/notif`

### 9. Monitoring dan Troubleshooting

Pantau log aplikasi untuk memastikan bahwa callback dari Faspay diterima dengan benar:

```bash
tail -f /var/www/bukaimei.com/html/storage/logs/laravel.log
```

## Update Aplikasi

Untuk memperbarui aplikasi yang sudah ter-deploy:

```bash
# Masuk ke direktori aplikasi
cd /var/www/bukaimei.com/html

# Pull perubahan terbaru
git pull

# Update dependencies
composer install --no-dev --optimize-autoloader

# Jalankan migrasi terbaru
php artisan migrate

# Rebuild assets jika diperlukan
npm install
npm run prod

# Clear & cache konfigurasi
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Reset permisi
chmod -R 755 .
chmod -R 777 storage bootstrap/cache
```

## Backup Rutin

Lakukan backup rutin untuk database dan file aplikasi:

```bash
# Backup database
mysqldump -u bukaimei_user -p bukaimei_db > /backup/bukaimei_db_$(date +%Y%m%d).sql

# Backup aplikasi
tar -czf /backup/bukaimei_app_$(date +%Y%m%d).tar.gz /var/www/bukaimei.com/html
```

Anda bisa mengatur jadwal backup otomatis menggunakan crontab. 