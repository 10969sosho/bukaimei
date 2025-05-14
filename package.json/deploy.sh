#!/bin/bash

# Deployment script for bukaimei.com
echo "Starting deployment process for bukaimei.com..."

# Set environment variables
export APP_ENV=production
export APP_DEBUG=false
export APP_URL=https://bukaimei.com

# Create production .env file
echo "Creating production .env file..."
cat > .env << EOL
APP_NAME=bukaimei.com
APP_ENV=production
APP_KEY=base64:PtSuMfRYR3rAUpNnqeHZKuXSknGK21VXD6coJKxu3Qs=
APP_DEBUG=false
APP_URL=https://bukaimei.com

# Menekan pesan deprekatif
IGNITION_HIDE_DEPRECATED_WARNINGS=true

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=bukaimei_imei
DB_USERNAME=bukaimei_user
DB_PASSWORD=bukaimei_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mail.bukaimei.com
MAIL_PORT=465
MAIL_USERNAME=admin@bukaimei.com
MAIL_PASSWORD=bukaimei_mail_password
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS="admin@bukaimei.com"
MAIL_FROM_NAME="\${APP_NAME}"

AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false

PUSHER_APP_ID=
PUSHER_APP_KEY=
PUSHER_APP_SECRET=
PUSHER_HOST=
PUSHER_PORT=443
PUSHER_SCHEME=https
PUSHER_APP_CLUSTER=mt1

VITE_PUSHER_APP_KEY="\${PUSHER_APP_KEY}"
VITE_PUSHER_HOST="\${PUSHER_HOST}"
VITE_PUSHER_PORT="\${PUSHER_PORT}"
VITE_PUSHER_SCHEME="\${PUSHER_SCHEME}"
VITE_PUSHER_APP_CLUSTER="\${PUSHER_APP_CLUSTER}"

# Faspay Configuration
FASPAY_MERCHANT_ID=36237
FASPAY_USER_ID=bot36237
FASPAY_PASSWORD=p@ssw0rd
FASPAY_IS_PRODUCTION=true
FASPAY_BASE_URL=https://debit.faspay.co.id
FASPAY_TRANSACTION_ENDPOINT=/cvr/300011/10
EOL

# Clear caches
echo "Clearing Laravel caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Build assets for production (if using frontend build)
echo "Building frontend assets..."
npm run build

# Update composer dependencies for production
echo "Updating composer dependencies..."
composer install --no-dev --optimize-autoloader

# Run database migrations (if needed)
echo "Running database migrations..."
php artisan migrate --force

# Create storage link
echo "Creating storage link..."
php artisan storage:link

# Set proper permissions
echo "Setting proper permissions..."
chmod -R 755 public_html
chmod -R 755 storage
chmod -R 755 bootstrap/cache

# Generate optimized class loader
echo "Optimizing Laravel..."
php artisan optimize

echo "Deployment completed successfully!" 