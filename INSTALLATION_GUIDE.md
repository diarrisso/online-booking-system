# 📖 Guide d'Installation pour Cabinets Médicaux et Cliniques

Ce guide vous accompagne pas à pas dans l'installation du système de réservation en ligne pour votre cabinet ou clinique.

## 🎯 Ce dont vous avez besoin

### Matériel
- **Serveur ou ordinateur** avec au minimum :
  - 2 CPU cores
  - 4 GB RAM
  - 20 GB d'espace disque
  - Connexion Internet stable

### Accès Technique
- Accès administrateur à votre serveur
- Compte email professionnel (pour les notifications)
- Nom de domaine (optionnel mais recommandé)

## 🔧 Installation Automatique (Recommandé)

Nous avons créé un script d'installation automatique qui configure tout pour vous.

### Sur Linux/Mac

```bash
curl -fsSL https://raw.githubusercontent.com/votre-repo/online-booking-system/main/install.sh | bash
```

### Sur Windows

1. Téléchargez [install.bat](https://raw.githubusercontent.com/votre-repo/online-booking-system/main/install.bat)
2. Double-cliquez sur le fichier
3. Suivez les instructions à l'écran

Le script va :
- ✅ Vérifier les prérequis
- ✅ Installer les dépendances nécessaires
- ✅ Configurer la base de données
- ✅ Créer un compte administrateur
- ✅ Démarrer l'application

## 📝 Installation Manuelle

Si vous préférez installer manuellement ou si le script automatique ne fonctionne pas :

### Étape 1 : Installer les prérequis

#### Sur Ubuntu/Debian

```bash
# Mettre à jour le système
sudo apt update && sudo apt upgrade -y

# Installer PHP et extensions
sudo apt install -y php8.2 php8.2-cli php8.2-fpm php8.2-mysql php8.2-xml \
    php8.2-mbstring php8.2-curl php8.2-zip php8.2-gd

# Installer Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Installer Node.js et NPM
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install -y nodejs

# Installer MySQL
sudo apt install -y mysql-server
```

#### Sur CentOS/RHEL

```bash
# Mettre à jour le système
sudo yum update -y

# Installer PHP
sudo yum install -y php php-cli php-fpm php-mysqlnd php-xml php-mbstring \
    php-curl php-zip php-gd

# Installer Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Installer Node.js
curl -fsSL https://rpm.nodesource.com/setup_18.x | sudo bash -
sudo yum install -y nodejs

# Installer MySQL
sudo yum install -y mysql-server
sudo systemctl start mysqld
sudo systemctl enable mysqld
```

### Étape 2 : Télécharger l'application

```bash
# Télécharger depuis GitHub
git clone https://github.com/votre-username/online-booking-system.git
cd online-booking-system

# OU télécharger l'archive ZIP
wget https://github.com/votre-username/online-booking-system/archive/main.zip
unzip main.zip
cd online-booking-system-main
```

### Étape 3 : Installer les dépendances

```bash
# Installer les dépendances PHP
composer install --no-dev --optimize-autoloader

# Installer les dépendances JavaScript
npm install
npm run build
```

### Étape 4 : Configurer la base de données

```bash
# Se connecter à MySQL
sudo mysql

# Dans MySQL, créer la base de données
CREATE DATABASE online_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'booking_user'@'localhost' IDENTIFIED BY 'mot_de_passe_securise';
GRANT ALL PRIVILEGES ON online_booking.* TO 'booking_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### Étape 5 : Configurer l'application

```bash
# Copier le fichier de configuration
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

Éditez le fichier `.env` avec vos informations :

```env
APP_NAME="Votre Clinique"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_booking
DB_USERNAME=booking_user
DB_PASSWORD=mot_de_passe_securise

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=votre-email@gmail.com
MAIL_PASSWORD=votre-mot-de-passe-app
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-clinique.com
MAIL_FROM_NAME="${APP_NAME}"
```

### Étape 6 : Initialiser la base de données

```bash
# Exécuter les migrations
php artisan migrate --force

# Charger les données de base
php artisan db:seed --class=DatabaseSeeder
```

### Étape 7 : Optimiser pour la production

```bash
# Mettre en cache les configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Définir les permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Étape 8 : Configurer le serveur web

#### Avec Nginx

Créez le fichier `/etc/nginx/sites-available/booking-system` :

```nginx
server {
    listen 80;
    server_name votre-domaine.com;
    root /path/to/online-booking-system/public;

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
}
```

Activez le site :

```bash
sudo ln -s /etc/nginx/sites-available/booking-system /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### Avec Apache

Créez le fichier `/etc/apache2/sites-available/booking-system.conf` :

```apache
<VirtualHost *:80>
    ServerName votre-domaine.com
    DocumentRoot /path/to/online-booking-system/public

    <Directory /path/to/online-booking-system/public>
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/booking-error.log
    CustomLog ${APACHE_LOG_DIR}/booking-access.log combined
</VirtualHost>
```

Activez le site :

```bash
sudo a2enmod rewrite
sudo a2ensite booking-system
sudo systemctl reload apache2
```

### Étape 9 : Sécuriser avec HTTPS (SSL)

```bash
# Installer Certbot
sudo apt install certbot python3-certbot-nginx

# Obtenir un certificat SSL gratuit
sudo certbot --nginx -d votre-domaine.com
```

### Étape 10 : Configurer les tâches automatiques

```bash
# Éditer le crontab
crontab -e

# Ajouter cette ligne :
* * * * * cd /path/to/online-booking-system && php artisan schedule:run >> /dev/null 2>&1
```

### Étape 11 : Créer le premier compte administrateur

```bash
php artisan tinker
```

Dans tinker :

```php
$user = App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@votre-clinique.com',
    'password' => bcrypt('mot_de_passe_securise'),
    'email_verified_at' => now()
]);
```

## ✅ Vérification de l'installation

1. Ouvrez votre navigateur
2. Accédez à `https://votre-domaine.com`
3. Vous devriez voir la page d'accueil
4. Connectez-vous avec le compte admin créé
5. Testez la création d'un rendez-vous

## 🔧 Configuration Post-Installation

### 1. Configurer les créneaux horaires

Accédez au panel d'administration et configurez :
- Les horaires de votre cabinet
- Les jours de travail
- Les créneaux disponibles pour chaque médecin

### 2. Ajouter les médecins

1. Allez dans "Administration" > "Médecins"
2. Cliquez sur "Ajouter un médecin"
3. Remplissez les informations

### 3. Configurer les types de rendez-vous

1. Allez dans "Administration" > "Types de rendez-vous"
2. Ajoutez vos types (Consultation, Suivi, Urgence, etc.)
3. Définissez la durée pour chaque type

### 4. Configurer les assurances

1. Allez dans "Administration" > "Assurances"
2. Ajoutez les assurances que vous acceptez

### 5. Personnaliser les emails

Modifiez les templates d'email dans `resources/views/emails/`

### 6. Configurer les rappels automatiques

Dans `.env`, activez les rappels :

```env
APPOINTMENT_REMINDER_ENABLED=true
APPOINTMENT_REMINDER_DAYS_BEFORE=1
```

## 🆘 Dépannage

### Problème : Page blanche

```bash
# Vérifier les logs
tail -f storage/logs/laravel.log

# Vérifier les permissions
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Problème : Erreur 500

```bash
# Activer le mode debug temporairement
php artisan config:clear
# Modifier APP_DEBUG=true dans .env
# Consulter l'erreur dans le navigateur
# NE PAS OUBLIER de remettre APP_DEBUG=false
```

### Problème : Les emails ne partent pas

1. Vérifiez vos paramètres MAIL dans `.env`
2. Testez l'envoi d'email :

```bash
php artisan tinker
Mail::raw('Test', function($message) {
    $message->to('votre-email@example.com')->subject('Test');
});
```

### Problème : Base de données inaccessible

```bash
# Vérifier que MySQL est démarré
sudo systemctl status mysql

# Tester la connexion
mysql -u booking_user -p online_booking
```

## 📞 Support Technique

Si vous rencontrez des difficultés :

1. **Documentation** : Consultez la [documentation complète](https://docs.votre-clinique.com)
2. **Email** : support@votre-clinique.com
3. **Téléphone** : +33 X XX XX XX XX (Lun-Ven 9h-18h)
4. **Assistance à distance** : Nous proposons un service d'installation assistée

## 💰 Services Professionnels

Nous offrons les services suivants pour les cliniques :

- ✅ **Installation complète** : 300€ (installation + configuration + formation)
- ✅ **Formation du personnel** : 150€/session (2h)
- ✅ **Personnalisation** : Sur devis
- ✅ **Maintenance** : À partir de 50€/mois
- ✅ **Support prioritaire** : À partir de 100€/mois

## 🎓 Formation

Nous proposons des sessions de formation pour :
- Le personnel d'accueil
- Les médecins
- Les administrateurs système

**Durée** : 2 heures
**Format** : En ligne ou sur site
**Prix** : 150€/session

## 📈 Prochaines Étapes

Après l'installation :

1. ✅ Former votre équipe
2. ✅ Importer vos patients existants (nous pouvons vous aider)
3. ✅ Tester le système en interne
4. ✅ Lancer progressivement auprès de vos patients
5. ✅ Recueillir les retours et ajuster

---

**Félicitations !** Votre système de réservation est maintenant opérationnel. 🎉

Besoin d'aide ? Contactez-nous à support@votre-clinique.com
