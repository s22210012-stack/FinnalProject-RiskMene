#!/bin/sh

echo "🚀 Starting Analysis Risk Management Container..."

# Tunggu database ready
echo "⏳ Waiting for MySQL..."
until php -r "
try {
    new PDO('mysql:host=db_web_sistem;dbname=risk_management', 'float', '333');
    echo 'Database connected!';
} catch (Exception \$e) {
    exit(1);
}
"; do
  sleep 3
done

echo "✅ Database Ready!"

# Set permission writable untuk CI4
echo "🔐 Setting permissions..."
chown -R www-data:www-data /var/www/html
chmod -R 775 /var/www/html/writable

# Run migration otomatis
if [ -f spark ]; then
  echo "🛠 Running migration..."
  php spark migrate --all
fi

echo "🌍 Starting Apache..."
exec apache2-foreground