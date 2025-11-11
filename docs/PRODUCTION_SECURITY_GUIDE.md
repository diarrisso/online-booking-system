# Guide de Sécurité Production - Cabinet Médical

Ce guide couvre la sécurisation complète de l'application en production, incluant l'infrastructure serveur, l'application Laravel, et l'IA Ollama.

## 📋 Table des Matières

- [Architecture Sécurisée](#architecture-sécurisée)
- [Sécurité Serveur Linux](#sécurité-serveur-linux)
- [Sécurité Application Laravel](#sécurité-application-laravel)
- [Sécurité Base de Données](#sécurité-base-de-données)
- [Sécurité Ollama/IA](#sécurité-ollamai)
- [SSL/TLS et HTTPS](#ssltls-et-https)
- [Firewall et Réseau](#firewall-et-réseau)
- [Monitoring et Alertes](#monitoring-et-alertes)
- [Backup et Recovery](#backup-et-recovery)
- [Conformité RGPD/HDS](#conformité-rgpdhds)
- [Checklist Pré-Production](#checklist-pré-production)

---

## 🏗️ Architecture Sécurisée

### Architecture Recommandée (2 Serveurs)

```
                    INTERNET
                       │
                       │ HTTPS (443)
                       ▼
              ┌────────────────┐
              │   Cloudflare   │ ← Protection DDoS
              │   ou Nginx     │
              └────────┬───────┘
                       │
                       │ Réseau Privé
                       ▼
    ┌──────────────────────────────────────┐
    │   SERVEUR WEB (DMZ)                  │
    │   ┌──────────┐    ┌──────────┐      │
    │   │  Nginx   │───►│  Laravel │      │
    │   │  (80)    │    │  (9000)  │      │
    │   └──────────┘    └──────────┘      │
    │                                      │
    │   IP Publique: 203.0.113.10         │
    │   IP Privée: 192.168.1.10           │
    └──────────┬───────────────────────────┘
               │
               │ LAN Privé (pas Internet)
               │
    ┌──────────▼───────────────────────────┐
    │   SERVEUR IA (Backend sécurisé)      │
    │   ┌──────────┐    ┌──────────┐      │
    │   │  Ollama  │    │  MySQL   │      │
    │   │  (11434) │    │  (3306)  │      │
    │   └──────────┘    └──────────┘      │
    │                                      │
    │   IP Privée: 192.168.1.20           │
    │   PAS d'IP publique                 │
    └──────────────────────────────────────┘
```

**Règles de sécurité:**
1. ✅ Serveur IA JAMAIS exposé à Internet
2. ✅ Communication uniquement via LAN privé
3. ✅ Base de données JAMAIS accessible depuis Internet
4. ✅ Firewall strict sur les deux serveurs

---

## 🔒 Sécurité Serveur Linux

### 1. Configuration Initiale (Ubuntu 22.04/24.04)

#### A. Utilisateur Non-Root

```bash
# NE JAMAIS utiliser root en production!
# Créer un utilisateur dédié
adduser medicalapp
usermod -aG sudo medicalapp

# Désactiver login root SSH
sudo vim /etc/ssh/sshd_config
# Modifier:
PermitRootLogin no
PasswordAuthentication no  # Utiliser clés SSH uniquement

sudo systemctl restart sshd
```

#### B. Authentification SSH par Clés

```bash
# Sur votre machine locale (pas le serveur!)
ssh-keygen -t ed25519 -C "admin@cabinet-medical.fr" -f ~/.ssh/cabinet_medical_prod

# Copier la clé publique sur le serveur
ssh-copy-id -i ~/.ssh/cabinet_medical_prod.pub medicalapp@203.0.113.10

# Tester la connexion
ssh -i ~/.ssh/cabinet_medical_prod medicalapp@203.0.113.10

# Configuration ~/.ssh/config locale
cat >> ~/.ssh/config <<EOF
Host cabinet-prod
    HostName 203.0.113.10
    User medicalapp
    IdentityFile ~/.ssh/cabinet_medical_prod
    IdentitiesOnly yes
EOF

# Connexion simplifiée
ssh cabinet-prod
```

#### C. Fail2Ban (Protection Force Brute)

```bash
# Installer Fail2Ban
sudo apt update
sudo apt install fail2ban -y

# Configuration SSH
sudo tee /etc/fail2ban/jail.local > /dev/null <<'EOF'
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 3
destemail = admin@cabinet-medical.fr
sendername = Fail2Ban Cabinet Medical
action = %(action_mwl)s

[sshd]
enabled = true
port = ssh
logpath = /var/log/auth.log
maxretry = 3
bantime = 86400  # 24h

[nginx-http-auth]
enabled = true
filter = nginx-http-auth
port = http,https
logpath = /var/log/nginx/error.log

[nginx-limit-req]
enabled = true
filter = nginx-limit-req
port = http,https
logpath = /var/log/nginx/error.log

[nginx-botsearch]
enabled = true
port = http,https
logpath = /var/log/nginx/access.log
maxretry = 2
bantime = 172800  # 48h
EOF

# Démarrer Fail2Ban
sudo systemctl enable fail2ban
sudo systemctl start fail2ban

# Vérifier le statut
sudo fail2ban-client status
sudo fail2ban-client status sshd
```

#### D. Mises à Jour Automatiques

```bash
# Installer unattended-upgrades
sudo apt install unattended-upgrades apt-listchanges -y

# Configurer
sudo dpkg-reconfigure -plow unattended-upgrades

# Configuration avancée
sudo vim /etc/apt/apt.conf.d/50unattended-upgrades

# Décommenter/Modifier:
Unattended-Upgrade::Mail "admin@cabinet-medical.fr";
Unattended-Upgrade::MailReport "on-change";
Unattended-Upgrade::Remove-Unused-Dependencies "true";
Unattended-Upgrade::Automatic-Reboot "false";  # Jamais reboot auto!
Unattended-Upgrade::Automatic-Reboot-Time "03:00";

# Activer les mises à jour quotidiennes
sudo vim /etc/apt/apt.conf.d/20auto-upgrades
APT::Periodic::Update-Package-Lists "1";
APT::Periodic::Unattended-Upgrade "1";
APT::Periodic::Download-Upgradeable-Packages "1";
APT::Periodic::AutocleanInterval "7";
```

#### E. Audit de Sécurité avec Lynis

```bash
# Installer Lynis
sudo apt install lynis -y

# Lancer l'audit
sudo lynis audit system

# Résultats dans /var/log/lynis.log
# Score cible: > 80/100

# Corrections recommandées
sudo lynis show suggestions
```

---

## 🛡️ Firewall et Réseau

### 1. UFW (Uncomplicated Firewall)

#### Configuration Serveur Web (DMZ)

```bash
# Réinitialiser UFW
sudo ufw --force reset

# Politique par défaut: tout refuser
sudo ufw default deny incoming
sudo ufw default allow outgoing

# Autoriser SSH (depuis IP admin uniquement!)
sudo ufw allow from 198.51.100.50 to any port 22 proto tcp comment 'SSH Admin'

# Autoriser HTTP/HTTPS (tout le monde)
sudo ufw allow 80/tcp comment 'HTTP'
sudo ufw allow 443/tcp comment 'HTTPS'

# Autoriser communication avec serveur IA (LAN privé)
sudo ufw allow from 192.168.1.20 to any port 3306 proto tcp comment 'MySQL depuis serveur IA'
sudo ufw allow to 192.168.1.20 port 11434 proto tcp comment 'Ollama sur serveur IA'

# Activer UFW
sudo ufw enable

# Vérifier
sudo ufw status numbered
```

#### Configuration Serveur IA (Backend)

```bash
# Réinitialiser UFW
sudo ufw --force reset

# Politique par défaut: tout refuser
sudo ufw default deny incoming
sudo ufw default allow outgoing

# Autoriser SSH (depuis IP admin uniquement!)
sudo ufw allow from 198.51.100.50 to any port 22 proto tcp comment 'SSH Admin'

# Autoriser UNIQUEMENT le serveur web
sudo ufw allow from 192.168.1.10 to any port 11434 proto tcp comment 'Ollama depuis serveur web'
sudo ufw allow from 192.168.1.10 to any port 3306 proto tcp comment 'MySQL depuis serveur web'

# BLOQUER tout autre accès à Ollama et MySQL
sudo ufw deny 11434
sudo ufw deny 3306

# Activer UFW
sudo ufw enable

# Vérifier
sudo ufw status numbered
```

### 2. Iptables (Configuration Avancée)

Si vous avez besoin de règles plus complexes:

```bash
# Script de configuration iptables
sudo tee /etc/iptables/rules.v4 > /dev/null <<'EOF'
*filter
:INPUT DROP [0:0]
:FORWARD DROP [0:0]
:OUTPUT ACCEPT [0:0]

# Loopback
-A INPUT -i lo -j ACCEPT

# Connexions établies
-A INPUT -m conntrack --ctstate ESTABLISHED,RELATED -j ACCEPT

# SSH depuis admin uniquement
-A INPUT -s 198.51.100.50 -p tcp --dport 22 -m conntrack --ctstate NEW -j ACCEPT

# HTTP/HTTPS
-A INPUT -p tcp --dport 80 -m conntrack --ctstate NEW -j ACCEPT
-A INPUT -p tcp --dport 443 -m conntrack --ctstate NEW -j ACCEPT

# Protection DDoS
-A INPUT -p tcp --dport 80 -m limit --limit 25/minute --limit-burst 100 -j ACCEPT
-A INPUT -p tcp --dport 443 -m limit --limit 25/minute --limit-burst 100 -j ACCEPT

# Log des paquets bloqués
-A INPUT -m limit --limit 5/min -j LOG --log-prefix "iptables INPUT denied: " --log-level 7

COMMIT
EOF

# Charger les règles
sudo iptables-restore < /etc/iptables/rules.v4
```

---

## 🔐 SSL/TLS et HTTPS

### 1. Certificat SSL avec Let's Encrypt

```bash
# Installer Certbot
sudo apt install certbot python3-certbot-nginx -y

# Obtenir un certificat (méthode automatique)
sudo certbot --nginx -d cabinet-medical.fr -d www.cabinet-medical.fr

# Configuration manuelle si besoin
sudo certbot certonly --webroot -w /var/www/html \
    -d cabinet-medical.fr \
    -d www.cabinet-medical.fr \
    --email admin@cabinet-medical.fr \
    --agree-tos \
    --no-eff-email

# Renouvellement automatique
sudo certbot renew --dry-run

# Cron job de renouvellement (déjà créé par certbot)
sudo systemctl status certbot.timer
```

### 2. Configuration Nginx avec SSL Fort

```nginx
# /etc/nginx/sites-available/cabinet-medical

# Redirection HTTP → HTTPS
server {
    listen 80;
    listen [::]:80;
    server_name cabinet-medical.fr www.cabinet-medical.fr;

    return 301 https://$server_name$request_uri;
}

# Configuration HTTPS
server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name cabinet-medical.fr www.cabinet-medical.fr;

    root /var/www/cabinet-medical/public;
    index index.php;

    # Certificats SSL
    ssl_certificate /etc/letsencrypt/live/cabinet-medical.fr/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/cabinet-medical.fr/privkey.pem;

    # Configuration SSL FORTE (A+ sur SSL Labs)
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-ECDSA-AES128-GCM-SHA256:ECDHE-RSA-AES128-GCM-SHA256:ECDHE-ECDSA-AES256-GCM-SHA384:ECDHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers on;
    ssl_session_cache shared:SSL:10m;
    ssl_session_timeout 10m;
    ssl_stapling on;
    ssl_stapling_verify on;
    resolver 8.8.8.8 8.8.4.4 valid=300s;
    resolver_timeout 5s;

    # Headers de sécurité
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains; preload" always;
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    add_header Referrer-Policy "no-referrer-when-downgrade" always;
    add_header Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' 'unsafe-eval'; style-src 'self' 'unsafe-inline'; img-src 'self' data: https:; font-src 'self' data:; connect-src 'self';" always;
    add_header Permissions-Policy "geolocation=(), microphone=(), camera=()" always;

    # Cacher version Nginx
    server_tokens off;

    # Protection contre upload de fichiers malicieux
    client_max_body_size 20M;
    client_body_buffer_size 128k;

    # Timeout
    client_body_timeout 12;
    client_header_timeout 12;
    keepalive_timeout 15;
    send_timeout 10;

    # Rate limiting
    limit_req_zone $binary_remote_addr zone=login:10m rate=5r/m;
    limit_req_zone $binary_remote_addr zone=api:10m rate=30r/m;

    # Laravel
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP-FPM
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;

        # Sécurité PHP
        fastcgi_hide_header X-Powered-By;
        fastcgi_read_timeout 300;
    }

    # Rate limiting sur login
    location /login {
        limit_req zone=login burst=3 nodelay;
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Rate limiting sur API
    location /api/ {
        limit_req zone=api burst=10 nodelay;
        try_files $uri $uri/ /index.php?$query_string;
    }

    # Bloquer accès fichiers sensibles
    location ~ /\. {
        deny all;
    }

    location ~ /\.env {
        deny all;
    }

    location ~ /storage/app/private/ {
        deny all;
    }

    # Caching assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### 3. Test SSL Labs

```bash
# Tester votre configuration SSL
# Aller sur: https://www.ssllabs.com/ssltest/

# Objectif: Note A ou A+
```

---

## 🗄️ Sécurité Base de Données

### 1. Installation MySQL Sécurisée

```bash
# Installer MySQL 8.0
sudo apt install mysql-server -y

# Sécuriser MySQL (IMPORTANT!)
sudo mysql_secure_installation

# Réponses recommandées:
# - VALIDATE PASSWORD COMPONENT: Yes
# - Password validation policy: MEDIUM (1)
# - Remove anonymous users: Yes
# - Disallow root login remotely: Yes
# - Remove test database: Yes
# - Reload privilege tables: Yes
```

### 2. Utilisateur MySQL Dédié (Pas Root!)

```bash
# Se connecter à MySQL
sudo mysql

# Créer utilisateur dédié avec mot de passe FORT
CREATE USER 'medicalapp'@'localhost' IDENTIFIED WITH mysql_native_password BY 'VotreMo7DeP@sseT®èsSecurisé2024!';

# Si serveur séparé
CREATE USER 'medicalapp'@'192.168.1.10' IDENTIFIED WITH mysql_native_password BY 'VotreMo7DeP@sseT®èsSecurisé2024!';

# Créer la base de données
CREATE DATABASE cabinet_medical CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Donner UNIQUEMENT les privilèges nécessaires
GRANT SELECT, INSERT, UPDATE, DELETE, CREATE, DROP, INDEX, ALTER, CREATE TEMPORARY TABLES, LOCK TABLES ON cabinet_medical.* TO 'medicalapp'@'localhost';

# PAS de GRANT ALL!
# PAS de privilèges SUPER, FILE, PROCESS!

FLUSH PRIVILEGES;
EXIT;
```

### 3. Configuration MySQL Sécurisée

```bash
# /etc/mysql/mysql.conf.d/mysqld.cnf
sudo tee -a /etc/mysql/mysql.conf.d/mysqld.cnf > /dev/null <<'EOF'

# Sécurité
bind-address = 127.0.0.1  # Ou 192.168.1.20 si serveur séparé
skip-name-resolve
local-infile = 0

# Pas d'accès externe
skip-networking = 0  # Mais bind-address limite

# SSL pour connexions MySQL (optionnel mais recommandé)
require_secure_transport = ON

# Logs
log_error = /var/log/mysql/error.log
log_error_verbosity = 2
general_log = 0  # Désactiver en prod (performances)
slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 2

# Performances
max_connections = 50
max_user_connections = 40
EOF

# Redémarrer MySQL
sudo systemctl restart mysql
```

### 4. Chiffrement MySQL at Rest (Optionnel HDS)

```bash
# Générer clé de chiffrement
openssl rand -hex 32 > /var/lib/mysql-keyring/keyring

# Configuration MySQL pour chiffrement
sudo tee -a /etc/mysql/mysql.conf.d/mysqld.cnf > /dev/null <<'EOF'

# Chiffrement at rest
early-plugin-load = keyring_file.so
keyring_file_data = /var/lib/mysql-keyring/keyring

# Chiffrer nouvelles tables par défaut
default_table_encryption = ON
EOF

# Permissions
sudo chown mysql:mysql /var/lib/mysql-keyring/keyring
sudo chmod 600 /var/lib/mysql-keyring/keyring

# Redémarrer
sudo systemctl restart mysql

# Vérifier
mysql -u root -p
SHOW VARIABLES LIKE 'default_table_encryption';
```

### 5. Backup MySQL Chiffré

```bash
# Script de backup quotidien
sudo tee /usr/local/bin/mysql-backup.sh > /dev/null <<'EOF'
#!/bin/bash

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backup/mysql"
DB_NAME="cabinet_medical"
DB_USER="medicalapp"
DB_PASS="VotreMo7DeP@sseT®èsSecurisé2024!"

# Mot de passe pour chiffrement (générer avec: openssl rand -base64 32)
ENCRYPT_PASS="Ke3mP9xL4rT8nH2vB7cF5dW1yJ6sQ0zE"

mkdir -p $BACKUP_DIR

# Dump + chiffrement + compression
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME \
    | gzip \
    | openssl enc -aes-256-cbc -salt -pbkdf2 -pass pass:$ENCRYPT_PASS \
    > $BACKUP_DIR/cabinet_medical_$DATE.sql.gz.enc

# Conserver 30 jours
find $BACKUP_DIR -name "*.sql.gz.enc" -mtime +30 -delete

# Log
echo "$(date): Backup créé: cabinet_medical_$DATE.sql.gz.enc" >> /var/log/mysql-backup.log
EOF

sudo chmod +x /usr/local/bin/mysql-backup.sh

# Cron quotidien à 2h du matin
sudo crontab -e
0 2 * * * /usr/local/bin/mysql-backup.sh

# Restauration (si besoin)
# openssl enc -aes-256-cbc -d -pbkdf2 -pass pass:$ENCRYPT_PASS -in backup.sql.gz.enc | gunzip | mysql -u medicalapp -p cabinet_medical
```

---

## 🧠 Sécurité Ollama/IA

### 1. Isolation Ollama

```bash
# Créer utilisateur système dédié
sudo useradd -r -s /bin/false ollama

# Permissions strictes sur répertoire Ollama
sudo chown -R ollama:ollama /usr/share/ollama
sudo chmod 750 /usr/share/ollama

# Service systemd sécurisé
sudo tee /etc/systemd/system/ollama.service > /dev/null <<'EOF'
[Unit]
Description=Ollama Service
After=network-online.target

[Service]
Type=simple
User=ollama
Group=ollama
ExecStart=/usr/local/bin/ollama serve
Restart=always
RestartSec=3

# Sécurité renforcée
NoNewPrivileges=true
PrivateTmp=true
ProtectSystem=strict
ProtectHome=true
ReadWritePaths=/usr/share/ollama
ProtectKernelTunables=true
ProtectKernelModules=true
ProtectControlGroups=true

# Limites ressources
LimitNOFILE=65536
LimitNPROC=4096
MemoryLimit=70G

# Réseau
Environment="OLLAMA_HOST=127.0.0.1:11434"

[Install]
WantedBy=multi-user.target
EOF

sudo systemctl daemon-reload
sudo systemctl enable ollama
sudo systemctl start ollama
```

### 2. Rate Limiting Ollama (Nginx)

```nginx
# Configuration Nginx en proxy devant Ollama
upstream ollama_backend {
    server 127.0.0.1:11434;
    keepalive 32;
}

# Rate limiting (prévention abus)
limit_req_zone $binary_remote_addr zone=ollama_limit:10m rate=10r/m;

server {
    listen 11435 ssl;  # Port différent pour proxy
    server_name 192.168.1.20;

    # SSL local (certificat auto-signé)
    ssl_certificate /etc/ssl/certs/ollama-local.crt;
    ssl_certificate_key /etc/ssl/private/ollama-local.key;

    location / {
        # Rate limiting
        limit_req zone=ollama_limit burst=5 nodelay;

        # Proxy vers Ollama
        proxy_pass http://ollama_backend;
        proxy_http_version 1.1;
        proxy_set_header Connection "";
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;

        # Timeout long pour génération IA
        proxy_read_timeout 300s;
        proxy_connect_timeout 75s;
    }

    # Logs accès IA (RGPD: anonymiser IP)
    access_log /var/log/nginx/ollama-access.log;
    error_log /var/log/nginx/ollama-error.log;
}
```

### 3. Monitoring Ollama

```bash
# Script de monitoring
sudo tee /usr/local/bin/ollama-monitor.sh > /dev/null <<'EOF'
#!/bin/bash

# Vérifier si Ollama répond
if ! curl -sf http://localhost:11434/api/version > /dev/null; then
    echo "ALERTE: Ollama ne répond pas!" | mail -s "Ollama DOWN" admin@cabinet-medical.fr
    systemctl restart ollama
fi

# Vérifier utilisation RAM
MEMORY_USAGE=$(ps aux | grep ollama | awk '{sum+=$4} END {print sum}')
if (( $(echo "$MEMORY_USAGE > 90" | bc -l) )); then
    echo "ALERTE: Ollama utilise ${MEMORY_USAGE}% RAM" | mail -s "Ollama High Memory" admin@cabinet-medical.fr
fi
EOF

sudo chmod +x /usr/local/bin/ollama-monitor.sh

# Cron toutes les 5 minutes
sudo crontab -e
*/5 * * * * /usr/local/bin/ollama-monitor.sh
```

---

## 🔐 Sécurité Application Laravel

### 1. Configuration .env Production

```bash
# JAMAIS de debug en production!
APP_ENV=production
APP_DEBUG=false
APP_URL=https://cabinet-medical.fr

# Générer clé application UNIQUE
php artisan key:generate

# Session sécurisée
SESSION_DRIVER=redis
SESSION_LIFETIME=120
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
SESSION_SAME_SITE=lax

# Cache Redis
CACHE_STORE=redis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=UnMo7DePa$$eRedisF0rt!
REDIS_PORT=6379

# Base de données
DB_CONNECTION=mysql
DB_HOST=192.168.1.20
DB_PORT=3306
DB_DATABASE=cabinet_medical
DB_USERNAME=medicalapp
DB_PASSWORD=VotreMo7DeP@sseT®èsSecurisé2024!

# Mail production (Mailgun/SES)
MAIL_MAILER=smtp
MAIL_HOST=smtp.eu.mailgun.org
MAIL_PORT=587
MAIL_USERNAME=postmaster@mg.cabinet-medical.fr
MAIL_PASSWORD=VotreClé
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@cabinet-medical.fr

# IA Ollama (serveur backend)
AI_ENABLED=true
AI_PROVIDER=ollama
AI_MODEL=llama3:70b
OLLAMA_URL=http://192.168.1.20:11434
OLLAMA_TIMEOUT=180
```

### 2. Permissions Fichiers

```bash
# Propriétaire: www-data
sudo chown -R www-data:www-data /var/www/cabinet-medical

# Répertoires: 755
sudo find /var/www/cabinet-medical -type d -exec chmod 755 {} \;

# Fichiers: 644
sudo find /var/www/cabinet-medical -type f -exec chmod 644 {} \;

# Storage et cache: écriture
sudo chmod -R 775 /var/www/cabinet-medical/storage
sudo chmod -R 775 /var/www/cabinet-medical/bootstrap/cache

# .env: lecture seule propriétaire
sudo chmod 600 /var/www/cabinet-medical/.env
sudo chown www-data:www-data /var/www/cabinet-medical/.env
```

### 3. Optimisation Production

```bash
# Caching (IMPORTANT pour performances!)
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Optimisation autoloader
composer install --optimize-autoloader --no-dev

# Assets
npm run build
```

### 4. Protection CSRF et XSS

Laravel a déjà ces protections, vérifier qu'elles sont actives:

```php
// app/Http/Kernel.php
protected $middlewareGroups = [
    'web' => [
        \App\Http\Middleware\EncryptCookies::class,
        \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
        \Illuminate\Session\Middleware\StartSession::class,
        \Illuminate\View\Middleware\ShareErrorsFromSession::class,
        \App\Http\Middleware\VerifyCsrfToken::class,  // ← CSRF Protection
        \Illuminate\Routing\Middleware\SubstituteBindings::class,
    ],
];
```

---

## 📊 Monitoring et Alertes

### 1. Monitoring avec UptimeRobot (Gratuit)

Inscrivez-vous sur: https://uptimerobot.com

Configuration:
- **URL**: https://cabinet-medical.fr/health
- **Intervalle**: 5 minutes
- **Alerte email**: admin@cabinet-medical.fr
- **Alerte SMS**: Optionnel

### 2. Healthcheck Laravel

```php
// routes/web.php
Route::get('/health', function () {
    $checks = [
        'database' => false,
        'redis' => false,
        'ollama' => false,
        'storage_writable' => false,
    ];

    try {
        // Test database
        DB::connection()->getPdo();
        $checks['database'] = true;

        // Test Redis
        Cache::store('redis')->put('health_check', 'ok', 10);
        $checks['redis'] = true;

        // Test Ollama
        $response = Http::timeout(5)->get(config('ai.ollama.url') . '/api/version');
        $checks['ollama'] = $response->successful();

        // Test storage
        $checks['storage_writable'] = is_writable(storage_path());

        $allHealthy = !in_array(false, $checks, true);

        return response()->json([
            'status' => $allHealthy ? 'healthy' : 'unhealthy',
            'checks' => $checks,
            'timestamp' => now()->toIso8601String(),
        ], $allHealthy ? 200 : 503);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'unhealthy',
            'error' => $e->getMessage(),
        ], 503);
    }
});
```

### 3. Logs Centralisés

```bash
# Installer logrotate pour Laravel
sudo tee /etc/logrotate.d/laravel > /dev/null <<'EOF'
/var/www/cabinet-medical/storage/logs/*.log {
    daily
    rotate 30
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
    postrotate
        php /var/www/cabinet-medical/artisan cache:clear > /dev/null 2>&1
    endscript
}
EOF
```

---

## 💾 Backup et Recovery

### 1. Stratégie de Backup (Règle 3-2-1)

- **3** copies de vos données
- **2** types de média différents
- **1** copie off-site (externe)

```bash
# Script backup complet
sudo tee /usr/local/bin/full-backup.sh > /dev/null <<'EOF'
#!/bin/bash

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_ROOT="/backup"
ENCRYPT_PASS="Ke3mP9xL4rT8nH2vB7cF5dW1yJ6sQ0zE"

mkdir -p $BACKUP_ROOT/{mysql,files,config}

# 1. Backup MySQL
mysqldump -u medicalapp -p'VotreMo7DeP@sseT®èsSecurisé2024!' cabinet_medical \
    | gzip \
    | openssl enc -aes-256-cbc -salt -pbkdf2 -pass pass:$ENCRYPT_PASS \
    > $BACKUP_ROOT/mysql/db_$DATE.sql.gz.enc

# 2. Backup fichiers Laravel (storage)
tar czf - /var/www/cabinet-medical/storage \
    | openssl enc -aes-256-cbc -salt -pbkdf2 -pass pass:$ENCRYPT_PASS \
    > $BACKUP_ROOT/files/storage_$DATE.tar.gz.enc

# 3. Backup configuration
tar czf - /var/www/cabinet-medical/.env /etc/nginx/sites-available /etc/mysql \
    | openssl enc -aes-256-cbc -salt -pbkdf2 -pass pass:$ENCRYPT_PASS \
    > $BACKUP_ROOT/config/config_$DATE.tar.gz.enc

# 4. Upload vers S3 compatible (Scaleway/Wasabi EU)
# Installer: apt install s3cmd
s3cmd put $BACKUP_ROOT/**/*_$DATE.* s3://cabinet-medical-backups/

# 5. Nettoyage local (garder 7 jours)
find $BACKUP_ROOT -name "*.enc" -mtime +7 -delete

# Log
echo "$(date): Backup complet terminé: $DATE" >> /var/log/backup.log
EOF

sudo chmod +x /usr/local/bin/full-backup.sh

# Cron quotidien à 1h du matin
sudo crontab -e
0 1 * * * /usr/local/bin/full-backup.sh
```

### 2. Test de Restauration (IMPORTANT!)

```bash
# Tester restauration 1x par mois minimum!
# Script de restauration
sudo tee /usr/local/bin/restore-backup.sh > /dev/null <<'EOF'
#!/bin/bash

BACKUP_FILE=$1
ENCRYPT_PASS="Ke3mP9xL4rT8nH2vB7cF5dW1yJ6sQ0zE"

if [ -z "$BACKUP_FILE" ]; then
    echo "Usage: $0 <backup_file>"
    exit 1
fi

echo "Restauration de $BACKUP_FILE"

# MySQL
if [[ $BACKUP_FILE == *"db_"* ]]; then
    openssl enc -aes-256-cbc -d -pbkdf2 -pass pass:$ENCRYPT_PASS -in $BACKUP_FILE \
        | gunzip \
        | mysql -u medicalapp -p'VotreMo7DeP@sseT®èsSecurisé2024!' cabinet_medical
    echo "Base de données restaurée"
fi

# Storage
if [[ $BACKUP_FILE == *"storage_"* ]]; then
    openssl enc -aes-256-cbc -d -pbkdf2 -pass pass:$ENCRYPT_PASS -in $BACKUP_FILE \
        | tar xzf - -C /
    echo "Fichiers storage restaurés"
fi

# Config
if [[ $BACKUP_FILE == *"config_"* ]]; then
    openssl enc -aes-256-cbc -d -pbkdf2 -pass pass:$ENCRYPT_PASS -in $BACKUP_FILE \
        | tar xzf - -C /
    echo "Configuration restaurée"
fi
EOF

sudo chmod +x /usr/local/bin/restore-backup.sh
```

---

## 🏥 Conformité RGPD/HDS

### 1. Registre des Traitements (RGPD Article 30)

Documenter dans un fichier séparé:

```markdown
# Traitement 1: Gestion des dossiers patients
- **Base légale**: Consentement + Obligation légale (Code Santé Publique)
- **Données**: Nom, prénom, date naissance, adresse, NIR, antécédents médicaux
- **Finalité**: Suivi médical, facturation
- **Durée conservation**: 20 ans après dernier contact (obligation légale)
- **Destinataires**: Médecins du cabinet, secrétaires (accès restreint)
- **Transferts**: Aucun (données hébergées France)
- **Mesures sécurité**: Chiffrement, accès contrôlé, logs audit, backup chiffré

# Traitement 2: Analyse IA des dossiers médicaux
- **Base légale**: Intérêt légitime + Information du patient
- **Données**: Notes consultation, symptômes, antécédents
- **Finalité**: Aide à la décision médicale
- **Durée conservation**: Logs IA 6 mois maximum
- **Destinataires**: IA locale uniquement (pas de cloud)
- **Transferts**: AUCUN - traitement 100% local (Ollama)
- **Mesures sécurité**: Prompt injection protection, isolation réseau, logs anonymisés
```

### 2. Droits des Patients (RGPD)

Implémenter les endpoints:

```php
// routes/web.php (authentifié patient)
Route::middleware(['auth', 'role:patient'])->group(function () {

    // Droit d'accès (Article 15)
    Route::get('/mes-donnees/export', [PatientDataController::class, 'export']);

    // Droit de rectification (Article 16)
    Route::put('/mes-donnees/rectifier', [PatientDataController::class, 'rectify']);

    // Droit à l'effacement (Article 17)
    Route::delete('/mes-donnees/supprimer', [PatientDataController::class, 'delete']);

    // Droit à la portabilité (Article 20)
    Route::get('/mes-donnees/telecharger', [PatientDataController::class, 'download']);
});
```

### 3. Logs d'Audit RGPD

```php
// app/Services/AuditLogger.php
class AuditLogger
{
    public static function log(string $action, ?User $user = null, ?string $resource = null, array $context = [])
    {
        DB::table('audit_logs')->insert([
            'user_id' => $user?->id,
            'user_email' => $user?->email,
            'action' => $action,  // 'read', 'create', 'update', 'delete'
            'resource' => $resource,  // 'patient', 'appointment', etc.
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'context' => json_encode($context),
            'created_at' => now(),
        ]);
    }
}

// Utilisation dans les contrôleurs
public function show(Patient $patient)
{
    AuditLogger::log('read', auth()->user(), 'patient', ['patient_id' => $patient->id]);
    return view('patients.show', compact('patient'));
}
```

Migration pour audit_logs:
```php
Schema::create('audit_logs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->nullable();
    $table->string('user_email')->nullable();
    $table->string('action', 20);  // read, create, update, delete
    $table->string('resource', 50)->nullable();
    $table->ipAddress('ip_address');
    $table->text('user_agent')->nullable();
    $table->json('context')->nullable();
    $table->timestamp('created_at');

    $table->index(['user_id', 'created_at']);
    $table->index(['action', 'resource']);
    $table->index('created_at');
});
```

### 4. HDS (Hébergement Données de Santé)

Si vous devez être certifié HDS:

**Hébergeurs HDS Certifiés (France):**
- OVH (certifié HDS)
- Scaleway (certifié HDS)
- Outscale (Dassault Systèmes)
- Ikoula

**Checklist HDS:**
- [ ] Hébergeur certifié HDS
- [ ] Contrat d'hébergement HDS signé
- [ ] Plan de continuité d'activité (PCA)
- [ ] Plan de reprise d'activité (PRA)
- [ ] Chiffrement données at rest et in transit
- [ ] Authentification forte (2FA)
- [ ] Logs d'audit 3 ans minimum
- [ ] Backup quotidien testé mensuellement
- [ ] Procédure de gestion des incidents

---

## ✅ Checklist Pré-Production

### Infrastructure

- [ ] Serveur Linux à jour (Ubuntu 22.04/24.04 LTS)
- [ ] UFW/iptables configuré et testé
- [ ] Fail2Ban actif et alertes email configurées
- [ ] SSH par clés uniquement (pas de password)
- [ ] Root login SSH désactivé
- [ ] Certificat SSL Let's Encrypt installé
- [ ] Note A/A+ sur SSL Labs
- [ ] Mises à jour automatiques configurées

### Base de Données

- [ ] MySQL sécurisé (mysql_secure_installation)
- [ ] Utilisateur dédié créé (pas root)
- [ ] Privilèges minimaux accordés
- [ ] Bind-address configuré (pas 0.0.0.0)
- [ ] Backup quotidien automatique testé
- [ ] Backup off-site configuré

### Application Laravel

- [ ] APP_DEBUG=false
- [ ] APP_ENV=production
- [ ] SESSION_SECURE_COOKIE=true
- [ ] Permissions fichiers correctes (755/644)
- [ ] .env en 600 (lecture seule propriétaire)
- [ ] config:cache, route:cache, view:cache exécutés
- [ ] composer install --no-dev --optimize-autoloader
- [ ] npm run build exécuté
- [ ] Tests Pest tous verts

### Ollama/IA

- [ ] Ollama installé sur serveur backend isolé
- [ ] Firewall: accès Ollama restreint au serveur web uniquement
- [ ] Service systemd configuré et actif
- [ ] Modèle llama3:70b téléchargé
- [ ] Rate limiting Ollama configuré
- [ ] Prompt injection protection testée
- [ ] Logs IA configurés

### Monitoring

- [ ] UptimeRobot configuré
- [ ] Healthcheck endpoint /health actif
- [ ] Fail2Ban alertes email testées
- [ ] Logrotate configuré
- [ ] Backup automatique testé et validé
- [ ] Test de restauration effectué

### RGPD/Légal

- [ ] Registre des traitements complété
- [ ] Politique de confidentialité publiée
- [ ] Mentions légales à jour
- [ ] Consentement patients implémenté
- [ ] Droits RGPD implémentés (export, suppression)
- [ ] Logs d'audit actifs
- [ ] DPA signée si hébergeur externe

### Tests Finaux

```bash
# Test 1: SSL
curl -I https://cabinet-medical.fr

# Test 2: Redirection HTTP → HTTPS
curl -I http://cabinet-medical.fr

# Test 3: Healthcheck
curl https://cabinet-medical.fr/health

# Test 4: Headers sécurité
curl -I https://cabinet-medical.fr | grep -E "(Strict-Transport|X-Frame|X-Content)"

# Test 5: Login
curl -X POST https://cabinet-medical.fr/login -d "email=test&password=test" -c cookies.txt

# Test 6: Rate limiting
for i in {1..20}; do curl -I https://cabinet-medical.fr/login; done

# Test 7: Ollama (depuis serveur web)
curl http://192.168.1.20:11434/api/version

# Test 8: Ollama BLOQUÉ depuis Internet (doit échouer!)
curl http://VOTRE_IP_PUBLIQUE:11434/api/version

# Test 9: MySQL BLOQUÉ depuis Internet (doit échouer!)
mysql -h VOTRE_IP_PUBLIQUE -u medicalapp -p
```

---

## 📞 Incident Response

### En cas de Compromission

1. **Isoler immédiatement**
```bash
# Couper accès externe
sudo ufw deny from any to any

# Arrêter services
sudo systemctl stop nginx
sudo systemctl stop php8.3-fpm
```

2. **Analyser**
```bash
# Vérifier connexions
sudo netstat -tulpn

# Vérifier processus suspects
ps aux | grep -E "(nc|ncat|socat)"

# Logs SSH
sudo grep "Accepted" /var/log/auth.log | tail -50

# Logs Nginx
sudo tail -100 /var/log/nginx/access.log
```

3. **Notifier**
- CNIL (si données médicales compromises): 72h maximum
- Patients concernés (si applicable)
- Assurance cyber (si souscrite)

4. **Restaurer**
```bash
# Restaurer depuis backup propre
/usr/local/bin/restore-backup.sh /backup/db_20241020.sql.gz.enc

# Changer TOUS les mots de passe
# Régénérer clés API
# Analyser logs pour comprendre l'attaque
```

---

**Dernière mise à jour:** 2025-01-05
**Version:** 1.0
**Auteur:** Cabinet Médical Security Team
