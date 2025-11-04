# 🔧 Guide d'Installation et Configuration Redis

## Vue d'ensemble

Ce guide explique comment installer et configurer Redis pour optimiser les performances du système de gestion médical avec :
- **Cache Redis** - Cache des requêtes fréquentes, sessions
- **Queue Redis** - Jobs asynchrones (emails, notifications, exports)

---

## 📋 Prérequis

- Ubuntu/Debian Linux (ou WSL2)
- Accès sudo
- Laravel 12 déjà installé
- PHP 8.4 avec extension redis

---

## 1️⃣ Installation Redis Server

### Sur Ubuntu/Debian/WSL2

```bash
# Mise à jour des packages
sudo apt update

# Installation Redis
sudo apt install redis-server redis-tools -y

# Vérifier la version
redis-server --version
```

### Sur macOS (avec Homebrew)

```bash
brew install redis
brew services start redis
```

### Sur Windows (avec WSL2)

Suivre les instructions Ubuntu/Debian ci-dessus dans WSL2.

---

## 2️⃣ Configuration Redis Server

### Modifier le fichier de configuration

```bash
sudo nano /etc/redis/redis.conf
```

**Paramètres recommandés :**

```conf
# Bind à localhost uniquement (sécurité)
bind 127.0.0.1 ::1

# Port par défaut
port 6379

# Activer la persistance (optionnel pour production)
save 900 1
save 300 10
save 60 10000

# Limite mémoire (ajuster selon RAM disponible)
maxmemory 256mb
maxmemory-policy allkeys-lru

# Mot de passe (RECOMMANDÉ en production)
# requirepass VotreMotDePasseSecurise123

# Logging
loglevel notice
logfile /var/log/redis/redis-server.log
```

### Démarrer Redis

```bash
# Démarrer le service
sudo systemctl start redis-server

# Activer au démarrage
sudo systemctl enable redis-server

# Vérifier le statut
sudo systemctl status redis-server
```

### Tester la connexion

```bash
# Test simple
redis-cli ping
# Réponse attendue: PONG

# Test avec authentification (si mot de passe configuré)
redis-cli -a VotreMotDePasseSecurise123 ping
```

---

## 3️⃣ Installation Extension PHP Redis

### Avec PECL (recommandé)

```bash
# Installer PECL si nécessaire
sudo apt install php-pear php8.4-dev -y

# Installer l'extension Redis
sudo pecl install redis

# Activer l'extension
echo "extension=redis.so" | sudo tee /etc/php/8.4/cli/php.ini.d/20-redis.ini
echo "extension=redis.so" | sudo tee /etc/php/8.4/fpm/php.ini.d/20-redis.ini

# Redémarrer PHP-FPM (si utilisé)
sudo systemctl restart php8.4-fpm
```

### Avec apt (alternative)

```bash
sudo apt install php8.4-redis -y
```

### Vérifier l'installation

```bash
php -m | grep redis
# Devrait afficher: redis
```

---

## 4️⃣ Configuration Laravel

### Mise à jour du fichier .env

```bash
# Ouvrir le fichier
nano .env
```

**Modifier ces lignes :**

```env
# Cache
CACHE_STORE=redis
CACHE_PREFIX=medical_app

# Queue
QUEUE_CONNECTION=redis

# Session (optionnel - recommandé pour haute performance)
SESSION_DRIVER=redis

# Broadcast (pour Laravel Reverb)
BROADCAST_CONNECTION=reverb

# Redis
REDIS_CLIENT=phpredis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

**Si mot de passe Redis configuré :**

```env
REDIS_PASSWORD=VotreMotDePasseSecurise123
```

### Effacer le cache de configuration

```bash
php artisan config:clear
php artisan cache:clear
php artisan config:cache
```

---

## 5️⃣ Vérification de la Configuration

### Test connexion Redis depuis Laravel

```bash
php artisan tinker
```

```php
// Tester la connexion
Redis::ping();
// Retour attendu: "+PONG"

// Tester le cache
Cache::put('test', 'Redis fonctionne!', 60);
Cache::get('test');
// Retour: "Redis fonctionne!"

// Vérifier la queue
Queue::push(fn() => info('Test queue Redis'));
exit
```

### Vérifier via Redis CLI

```bash
# Se connecter à Redis
redis-cli

# Lister toutes les clés
KEYS *

# Voir les infos serveur
INFO

# Quitter
exit
```

---

## 6️⃣ Démarrage Queue Worker

### En développement (terminal unique)

```bash
php artisan queue:work redis --tries=3 --timeout=90
```

### En production (avec Supervisor)

**Installer Supervisor :**

```bash
sudo apt install supervisor -y
```

**Créer le fichier de configuration :**

```bash
sudo nano /etc/supervisor/conf.d/laravel-worker.conf
```

**Contenu :**

```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /home/masin/phpStormProjects/online-booking-system/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=masin
numprocs=2
redirect_stderr=true
stdout_logfile=/home/masin/phpStormProjects/online-booking-system/storage/logs/worker.log
stopwaitsecs=3600
```

**Démarrer Supervisor :**

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start laravel-worker:*

# Vérifier le statut
sudo supervisorctl status
```

---

## 7️⃣ Optimisations Recommandées

### A. Utiliser Redis pour les Sessions

**Avantages :**
- Performances accrues
- Sessions partagées entre serveurs (load balancing)
- Expiration automatique

**Configuration :**

```env
SESSION_DRIVER=redis
SESSION_CONNECTION=session
```

**Ajouter dans `config/database.php` :**

```php
'redis' => [
    'client' => env('REDIS_CLIENT', 'phpredis'),

    'options' => [
        'cluster' => env('REDIS_CLUSTER', 'redis'),
        'prefix' => env('REDIS_PREFIX', Str::slug(env('APP_NAME', 'laravel'), '_').'_database_'),
    ],

    'default' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_DB', '0'),
    ],

    'cache' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_CACHE_DB', '1'),
    ],

    'session' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_SESSION_DB', '2'),
    ],

    'queue' => [
        'url' => env('REDIS_URL'),
        'host' => env('REDIS_HOST', '127.0.0.1'),
        'username' => env('REDIS_USERNAME'),
        'password' => env('REDIS_PASSWORD'),
        'port' => env('REDIS_PORT', '6379'),
        'database' => env('REDIS_QUEUE_DB', '3'),
    ],
],
```

### B. Utiliser Redis pour le Cache de Configuration

```bash
# Mettre en cache les configurations
php artisan config:cache

# Mettre en cache les routes
php artisan route:cache

# Mettre en cache les vues
php artisan view:cache
```

### C. Monitoring Redis

**Via Redis CLI :**

```bash
# Statistiques en temps réel
redis-cli --stat

# Monitor les commandes en direct
redis-cli monitor

# Infos mémoire
redis-cli info memory
```

**Via Laravel Telescope :**

Laravel Telescope (déjà installé) monitore automatiquement les opérations Redis.

---

## 8️⃣ Cas d'Usage dans l'Application

### Cache

```php
// Cache des listes fréquentes
Cache::remember('active_doctors', 3600, function () {
    return Doctor::where('status', 'active')->get();
});

// Cache des statistiques dashboard
Cache::remember('dashboard_stats_'.auth()->id(), 600, function () {
    return $this->calculateStats();
});
```

### Queues

```php
// Envoyer email de rappel RDV (asynchrone)
SendAppointmentReminderJob::dispatch($appointment)->delay(now()->addDay());

// Générer rapport PDF (asynchrone)
GenerateMonthlyReportJob::dispatch($month, $year);

// Envoyer notifications en masse
SendBulkNotificationsJob::dispatch($users, $message);
```

---

## 🔧 Commandes Utiles

### Redis Server

```bash
# Démarrer
sudo systemctl start redis-server

# Arrêter
sudo systemctl stop redis-server

# Redémarrer
sudo systemctl restart redis-server

# Statut
sudo systemctl status redis-server

# Logs
sudo tail -f /var/log/redis/redis-server.log
```

### Laravel Cache

```bash
# Effacer tout le cache
php artisan cache:clear

# Effacer le cache Redis spécifiquement
php artisan cache:clear --store=redis

# Lister les routes en cache
php artisan route:list
```

### Laravel Queue

```bash
# Démarrer worker en dev
php artisan queue:work redis

# Lister les jobs en attente
php artisan queue:monitor

# Redémarrer les workers
php artisan queue:restart

# Purger les jobs échoués
php artisan queue:flush
```

---

## 🐛 Troubleshooting

### Redis ne démarre pas

```bash
# Vérifier les logs
sudo journalctl -u redis-server -n 50

# Tester la config
redis-server --test-config

# Permissions
sudo chown redis:redis /var/lib/redis
sudo chmod 750 /var/lib/redis
```

### Laravel ne se connecte pas à Redis

```bash
# Vérifier l'extension PHP
php -i | grep redis

# Tester la connexion manuellement
redis-cli ping

# Effacer le cache Laravel
php artisan config:clear && php artisan cache:clear
```

### Queue worker ne traite pas les jobs

```bash
# Vérifier les jobs en échec
php artisan queue:failed

# Relancer les jobs échoués
php artisan queue:retry all

# Augmenter le timeout
php artisan queue:work redis --timeout=300
```

---

## 📊 Monitoring Production

### Avec RedisInsight (GUI gratuit)

```bash
# Télécharger depuis: https://redis.com/redis-enterprise/redis-insight/
# Interface graphique pour monitorer Redis
```

### Avec Laravel Horizon (optionnel)

```bash
composer require laravel/horizon
php artisan horizon:install
php artisan migrate
php artisan horizon
```

Accès: `http://localhost/horizon`

---

## 🔐 Sécurité Production

1. **Activer l'authentification Redis**
   ```conf
   requirepass MotDePasseSecurise123
   ```

2. **Firewall**
   ```bash
   sudo ufw allow 6379/tcp
   sudo ufw enable
   ```

3. **Bind localhost uniquement** (si pas de cluster)
   ```conf
   bind 127.0.0.1
   ```

4. **Désactiver commandes dangereuses**
   ```conf
   rename-command FLUSHDB ""
   rename-command FLUSHALL ""
   rename-command CONFIG ""
   ```

---

## ✅ Checklist Installation

- [ ] Redis server installé et démarré
- [ ] Extension PHP redis installée
- [ ] `.env` configuré avec Redis
- [ ] Tests connexion réussis (`redis-cli ping`)
- [ ] Cache Laravel utilise Redis
- [ ] Queue Laravel utilise Redis
- [ ] Queue worker démarré (dev) ou Supervisor configuré (prod)
- [ ] Sessions migrées vers Redis (optionnel)
- [ ] Monitoring configuré

---

**Date de création:** 2025-11-04
**Testé avec:** Laravel 12, PHP 8.4, Redis 7.x
**Auteur:** Claude Code
