# 🚀 Guide de Déploiement

## Prérequis

- **Serveur** : Ubuntu 20.04+ ou similaire
- **PHP** : 8.2+
- **Node.js** : 20.x
- **MySQL** : 8.0+
- **Redis** : 7.x
- **Nginx** ou Apache
- **SSL Certificate** (Let's Encrypt recommandé)

---

## 1. Configuration du serveur

### Installer les dépendances

```bash
# Mettre à jour le système
sudo apt update && sudo apt upgrade -y

# Installer PHP 8.2
sudo apt install php8.2 php8.2-fpm php8.2-mysql php8.2-redis \
  php8.2-mbstring php8.2-xml php8.2-curl php8.2-zip \
  php8.2-gd php8.2-bcmath -y

# Installer MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Installer Redis
sudo apt install redis-server -y
sudo systemctl enable redis-server

# Installer Node.js 20
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install nodejs -y

# Installer Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

---

## 2. Déploiement de l'application

### Cloner le projet

```bash
cd /var/www
sudo git clone https://github.com/votre-org/medical-app.git
cd medical-app
sudo chown -R www-data:www-data .
```

### Installer les dépendances

```bash
# PHP
composer install --optimize-autoloader --no-dev

# Node.js
npm ci
npm run build
```

### Configuration

```bash
# Copier .env
cp .env.example .env

# Générer la clé d'application
php artisan key:generate

# Configurer .env avec vos valeurs de production
nano .env
```

**Variables importantes à configurer :**

```env
APP_NAME="Cabinet Médical"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

# Base de données
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=medical_app_prod
DB_USERNAME=medical_user
DB_PASSWORD=VOTRE_MOT_DE_PASSE_FORT

# Redis
CACHE_STORE=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# Email (exemple avec Mailgun)
MAIL_MAILER=mailgun
MAILGUN_DOMAIN=votre-domaine.com
MAILGUN_SECRET=votre_clé_api

# SMS (exemple avec Twilio)
TWILIO_SID=votre_sid
TWILIO_TOKEN=votre_token
TWILIO_FROM=+33123456789
```

### Base de données

```bash
# Créer la base de données
sudo mysql -u root -p
CREATE DATABASE medical_app_prod CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'medical_user'@'localhost' IDENTIFIED BY 'VOTRE_MOT_DE_PASSE_FORT';
GRANT ALL PRIVILEGES ON medical_app_prod.* TO 'medical_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# Migrer
php artisan migrate --force

# Seed (si première installation)
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=AdminUserSeeder
php artisan db:seed --class=SpecializationSeeder
```

### Permissions

```bash
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

---

## 3. Configuration Nginx

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name votre-domaine.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name votre-domaine.com;
    root /var/www/medical-app/public;

    # SSL (Let's Encrypt)
    ssl_certificate /etc/letsencrypt/live/votre-domaine.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/votre-domaine.com/privkey.pem;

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
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Upload limit (pour documents patients)
    client_max_body_size 20M;
}
```

```bash
# Activer le site
sudo ln -s /etc/nginx/sites-available/medical-app /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

---

## 4. Configuration SSL (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx -y
sudo certbot --nginx -d votre-domaine.com
sudo systemctl reload nginx
```

---

## 5. Queue Worker (Supervisor)

```bash
sudo apt install supervisor -y

# Créer la config
sudo nano /etc/supervisor/conf.d/medical-app-worker.conf
```

```ini
[program:medical-app-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/medical-app/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/medical-app/storage/logs/worker.log
stopwaitsecs=3600
```

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start medical-app-worker:*
```

---

## 6. Cron Jobs

```bash
sudo crontab -e
```

Ajouter :

```cron
* * * * * cd /var/www/medical-app && php artisan schedule:run >> /dev/null 2>&1
```

---

## 7. Optimisations production

```bash
# Cache des configs
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimiser Composer
composer install --optimize-autoloader --no-dev

# Warm up cache
php artisan cache:warmup
```

---

## 8. Monitoring et Logs

### Logs Laravel

```bash
# Voir les logs en temps réel
tail -f storage/logs/laravel.log

# Rotation des logs (déjà configurée dans Laravel)
```

### Monitoring avec Laravel Telescope (optionnel)

```bash
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

**⚠️ Important :** Sécurisez Telescope en production !

---

## 9. Backup automatique

```bash
# Installer Laravel Backup
composer require spatie/laravel-backup

# Publier la config
php artisan vendor:publish --provider="Spatie\Backup\BackupServiceProvider"

# Configurer dans .env
BACKUP_DISK=s3
```

Ajouter au cron :

```cron
0 2 * * * cd /var/www/medical-app && php artisan backup:run
```

---

## 10. Mises à jour

### Déploiement d'une nouvelle version

```bash
cd /var/www/medical-app

# Mode maintenance
php artisan down

# Pull + install
git pull origin main
composer install --optimize-autoloader --no-dev
npm ci && npm run build

# Migrations
php artisan migrate --force

# Clear + cache
php artisan config:clear
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo supervisorctl restart medical-app-worker:*
php artisan queue:restart

# Up
php artisan up
```

---

## Checklist finale

- [ ] SSL activé et renouvelé automatiquement
- [ ] Firewall configuré (ufw)
- [ ] Redis sécurisé (password)
- [ ] MySQL sécurisé (password fort)
- [ ] Queue worker actif
- [ ] Cron scheduler actif
- [ ] Backups automatiques configurés
- [ ] Monitoring en place
- [ ] Logs rotatifs
- [ ] `.env` sécurisé (permissions 600)
- [ ] Debug mode désactivé
- [ ] Comptes admin créés
- [ ] Email/SMS testés

---

## Support

En cas de problème lors du déploiement :
- 📧 Email: devops@cabinet.com
- 📚 Documentation: https://docs.votre-domaine.com
- 🐛 Issues: https://github.com/votre-org/medical-app/issues
