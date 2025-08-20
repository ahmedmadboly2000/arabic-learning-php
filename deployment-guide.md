# Arabic Learning App - Laravel Backend Deployment Guide

## System Requirements

- PHP >= 8.1
- Composer
- MySQL or PostgreSQL database
- Apache or Nginx web server
- Node.js and NPM (for asset compilation)

## Local Development Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd arabic-learning-app/backend
```

### 2. Install PHP Dependencies
```bash
composer install
```

### 3. Configure Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit the `.env` file to configure your database and other settings:
```env
APP_NAME="Arabic Learning App"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arabic_learning
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Run Database Migrations
```bash
php artisan migrate
```

### 5. Seed the Database (Optional)
```bash
php artisan db:seed
```

### 6. Link Storage Directory
```bash
php artisan storage:link
```

### 7. Start Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`.

## Production Deployment

### 1. Server Preparation

#### Ubuntu/Debian
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP and extensions
sudo apt install php php-cli php-fpm php-json php-common php-mysql php-zip php-gd php-mbstring php-curl php-xml php-pear php-bcmath -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Apache and MySQL
sudo apt install apache2 mysql-server -y
```

#### CentOS/RHEL
```bash
# Install EPEL repository
sudo yum install epel-release -y

# Install PHP and extensions
sudo yum install php php-cli php-fpm php-mysql php-zip php-gd php-mbstring php-curl php-xml php-pear php-bcmath -y

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Apache and MySQL
sudo yum install httpd mariadb-server -y
```

### 2. Clone and Configure Application

```bash
# Create application directory
sudo mkdir -p /var/www/arabic-learning-app
sudo chown -R $USER:www-data /var/www/arabic-learning-app

# Clone repository
cd /var/www/arabic-learning-app
git clone <repository-url> .

# Install dependencies
composer install --optimize-autoloader --no-dev

# Set permissions
sudo chown -R www-data:www-data /var/www/arabic-learning-app
sudo chmod -R 755 /var/www/arabic-learning-app/storage
sudo chmod -R 755 /var/www/arabic-learning-app/bootstrap/cache
```

### 3. Configure Environment

```bash
# Create environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Edit .env file with production settings
nano .env
```

Example production `.env` configuration:
```env
APP_NAME="Arabic Learning App"
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=arabic_learning
DB_USERNAME=your_db_user
DB_PASSWORD=your_secure_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESESSION_DRIVER=file
QUEUE_CONNECTION=sync
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### 4. Database Setup

```bash
# Create database
mysql -u root -p
CREATE DATABASE arabic_learning CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'arabic_learning_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON arabic_learning.* TO 'arabic_learning_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Run migrations
php artisan migrate --force

# Seed database (if needed)
php artisan db:seed --force
```

### 5. Configure Web Server

#### Apache Configuration

Create a virtual host file:
```bash
sudo nano /etc/apache2/sites-available/arabic-learning-app.conf
```

Add the following configuration:
```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    ServerAlias www.yourdomain.com
    DocumentRoot /var/www/arabic-learning-app/public

    <Directory /var/www/arabic-learning-app/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/arabic-learning-app_error.log
    CustomLog ${APACHE_LOG_DIR}/arabic-learning-app_access.log combined
</VirtualHost>
```

Enable the site:
```bash
sudo a2ensite arabic-learning-app.conf
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx Configuration

Create a server block file:
```bash
sudo nano /etc/nginx/sites-available/arabic-learning-app
```

Add the following configuration:
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/arabic-learning-app/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/arabic-learning-app /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

### 6. Set Up SSL (Recommended)

Install Certbot:
```bash
sudo apt install certbot python3-certbot-apache  # For Apache
# or
sudo apt install certbot python3-certbot-nginx  # For Nginx
```

Obtain SSL certificate:
```bash
sudo certbot --apache -d yourdomain.com -d www.yourdomain.com  # For Apache
# or
sudo certbot --nginx -d yourdomain.com -d www.yourdomain.com  # For Nginx
```

### 7. Configure File Permissions

```bash
# Link storage directory
php artisan storage:link

# Set proper permissions
sudo chown -R www-data:www-data /var/www/arabic-learning-app
sudo chmod -R 755 /var/www/arabic-learning-app/storage
sudo chmod -R 755 /var/www/arabic-learning-app/bootstrap/cache
```

### 8. Set Up Cron Jobs

Laravel requires a cron job to run scheduled tasks:
```bash
sudo crontab -e
```

Add the following line:
```bash
* * * * * cd /var/www/arabic-learning-app && php artisan schedule:run >> /dev/null 2>&1
```

### 9. Configure Queue Workers (if using)

If you're using queues, set up a queue worker:
```bash
# Create a systemd service file
sudo nano /etc/systemd/system/arabic-learning-queue.service
```

Add the following content:
```ini
[Unit]
Description=Arabic Learning App Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/arabic-learning-app
ExecStart=/usr/bin/php artisan queue:work --sleep=3 --tries=3
Restart=always
RestartSec=3

[Install]
WantedBy=multi-user.target
```

Enable and start the service:
```bash
sudo systemctl enable arabic-learning-queue.service
sudo systemctl start arabic-learning-queue.service
```

## Environment-Specific Configuration

### Development Environment
```env
APP_ENV=local
APP_DEBUG=true
LOG_LEVEL=debug
```

### Staging Environment
```env
APP_ENV=staging
APP_DEBUG=false
LOG_LEVEL=info
```

### Production Environment
```env
APP_ENV=production
APP_DEBUG=false
LOG_LEVEL=error
```

## Caching Optimization

For production, enable caching:

```bash
# Configuration cache
php artisan config:cache

# Route cache
php artisan route:cache

# View cache
php artisan view:cache

# Event cache
php artisan event:cache
```

Note: Clear caches when deploying new code:
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan event:clear
```

## Monitoring and Maintenance

### Log Monitoring
```bash
# Monitor Laravel logs
tail -f /var/www/arabic-learning-app/storage/logs/laravel.log

# Monitor Apache/Nginx logs
tail -f /var/log/apache2/arabic-learning-app_error.log
tail -f /var/log/apache2/arabic-learning-app_access.log

# or for Nginx
tail -f /var/log/nginx/arabic-learning-app_error.log
tail -f /var/log/nginx/arabic-learning-app_access.log
```

### Database Backup
```bash
# Create a backup script
nano /home/ubuntu/backup-arabic-learning.sh
```

Add the following content:
```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u your_db_user -p'your_secure_password' arabic_learning > /home/ubuntu/backups/arabic_learning_$DATE.sql
gzip /home/ubuntu/backups/arabic_learning_$DATE.sql
find /home/ubuntu/backups -name "*.sql.gz" -mtime +30 -delete
```

Make it executable and schedule it:
```bash
chmod +x /home/ubuntu/backup-arabic-learning.sh
# Add to crontab to run daily at 2 AM
echo "0 2 * * * /home/ubuntu/backup-arabic-learning.sh" | crontab -
```

## Troubleshooting

### Common Issues

1. **Permission Denied Errors**
   ```bash
   sudo chown -R www-data:www-data /var/www/arabic-learning-app
   sudo chmod -R 755 /var/www/arabic-learning-app/storage
   ```

2. **500 Internal Server Error**
   - Check Laravel logs: `tail -f storage/logs/laravel.log`
   - Ensure `.env` file is properly configured
   - Verify database connection

3. **404 Not Found on Routes**
   - Ensure `mod_rewrite` is enabled for Apache
   - Check web server configuration
   - Verify application is in the correct document root

4. **File Upload Issues**
   - Check PHP upload limits in `php.ini`
   - Verify storage directory permissions
   - Ensure `storage:link` command has been run

### Useful Commands

```bash
# Check application status
php artisan about

# Clear all caches
php artisan optimize:clear

# Check database connection
php artisan db:show

# List all routes
php artisan route:list

# Check scheduled tasks
php artisan schedule:list
```

## Security Considerations

1. **File Permissions**
   - Set proper ownership and permissions for files and directories
   - Never give write access to the web server user on PHP files

2. **Environment Variables**
   - Never commit `.env` files to version control
   - Use strong, random passwords for database and application keys

3. **SSL/TLS**
   - Always use HTTPS in production
   - Keep SSL certificates up to date

4. **Firewall**
   - Configure firewall to only allow necessary ports (80, 443, 22)
   - Use fail2ban to prevent brute force attacks

5. **Updates**
   - Keep PHP, Laravel, and server software up to date
   - Regularly update Composer dependencies

## Performance Optimization

1. **OPcache**
   Enable OPcache in `php.ini`:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=256
   opcache.max_accelerated_files=20000
   opcache.validate_timestamps=0
   ```

2. **Database Indexes**
   Ensure proper database indexes on frequently queried columns

3. **Caching**
   - Use Redis or Memcached for application caching
   - Implement HTTP caching where appropriate

4. **CDN**
   - Use a CDN for static assets (images, audio files)
   - Configure proper cache headers

5. **Database Connection Pooling**
   - Use persistent database connections in production
   - Configure connection limits appropriately