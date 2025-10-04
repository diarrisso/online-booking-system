#!/bin/bash

################################################################################
# Installation Script for Online Booking System
# Pour cabinets médicaux et cliniques
################################################################################

set -e

# Couleurs pour l'affichage
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Fonctions utilitaires
print_header() {
    echo -e "${BLUE}"
    echo "╔════════════════════════════════════════════════════════════╗"
    echo "║                                                            ║"
    echo "║      🏥 Online Booking System - Installation 🏥           ║"
    echo "║                                                            ║"
    echo "║         Système de Réservation pour Cliniques             ║"
    echo "║                                                            ║"
    echo "╚════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"
}

print_success() {
    echo -e "${GREEN}✅ $1${NC}"
}

print_error() {
    echo -e "${RED}❌ $1${NC}"
}

print_warning() {
    echo -e "${YELLOW}⚠️  $1${NC}"
}

print_info() {
    echo -e "${BLUE}ℹ️  $1${NC}"
}

# Vérifier si la commande existe
command_exists() {
    command -v "$1" >/dev/null 2>&1
}

# Vérifier les prérequis
check_prerequisites() {
    print_info "Vérification des prérequis..."

    local missing_deps=()

    # Vérifier PHP
    if command_exists php; then
        PHP_VERSION=$(php -r 'echo PHP_VERSION;')
        print_success "PHP $PHP_VERSION trouvé"
    else
        missing_deps+=("php")
    fi

    # Vérifier Composer
    if command_exists composer; then
        print_success "Composer trouvé"
    else
        missing_deps+=("composer")
    fi

    # Vérifier Node.js
    if command_exists node; then
        NODE_VERSION=$(node --version)
        print_success "Node.js $NODE_VERSION trouvé"
    else
        missing_deps+=("node")
    fi

    # Vérifier NPM
    if command_exists npm; then
        NPM_VERSION=$(npm --version)
        print_success "NPM $NPM_VERSION trouvé"
    else
        missing_deps+=("npm")
    fi

    # Vérifier MySQL
    if command_exists mysql; then
        print_success "MySQL trouvé"
    else
        missing_deps+=("mysql")
    fi

    if [ ${#missing_deps[@]} -ne 0 ]; then
        print_error "Dépendances manquantes: ${missing_deps[*]}"
        print_info "Voulez-vous installer les dépendances manquantes? (o/n)"
        read -r install_deps
        if [ "$install_deps" = "o" ] || [ "$install_deps" = "O" ]; then
            install_dependencies
        else
            print_error "Installation annulée. Veuillez installer les dépendances manuellement."
            exit 1
        fi
    else
        print_success "Tous les prérequis sont installés!"
    fi
}

# Installer les dépendances
install_dependencies() {
    print_info "Installation des dépendances..."

    if [[ "$OSTYPE" == "linux-gnu"* ]]; then
        if command_exists apt-get; then
            # Ubuntu/Debian
            sudo apt-get update
            sudo apt-get install -y php php-cli php-fpm php-mysql php-xml php-mbstring \
                php-curl php-zip php-gd curl git mysql-server

            # Installer Composer
            curl -sS https://getcomposer.org/installer | php
            sudo mv composer.phar /usr/local/bin/composer

            # Installer Node.js
            curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
            sudo apt-get install -y nodejs

        elif command_exists yum; then
            # CentOS/RHEL
            sudo yum install -y php php-cli php-fpm php-mysqlnd php-xml php-mbstring \
                php-curl php-zip php-gd curl git mysql-server

            # Installer Composer
            curl -sS https://getcomposer.org/installer | php
            sudo mv composer.phar /usr/local/bin/composer

            # Installer Node.js
            curl -fsSL https://rpm.nodesource.com/setup_18.x | sudo bash -
            sudo yum install -y nodejs
        fi
    elif [[ "$OSTYPE" == "darwin"* ]]; then
        # macOS
        if command_exists brew; then
            brew install php composer node mysql
        else
            print_error "Homebrew n'est pas installé. Installez-le depuis https://brew.sh"
            exit 1
        fi
    fi

    print_success "Dépendances installées!"
}

# Configuration de la base de données
setup_database() {
    print_info "Configuration de la base de données..."

    echo "Nom de la base de données (défaut: online_booking):"
    read -r DB_NAME
    DB_NAME=${DB_NAME:-online_booking}

    echo "Utilisateur MySQL (défaut: booking_user):"
    read -r DB_USER
    DB_USER=${DB_USER:-booking_user}

    echo "Mot de passe MySQL:"
    read -rs DB_PASS
    echo

    echo "Host MySQL (défaut: 127.0.0.1):"
    read -r DB_HOST
    DB_HOST=${DB_HOST:-127.0.0.1}

    # Créer la base de données
    print_info "Création de la base de données..."
    mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    mysql -u root -p -e "CREATE USER IF NOT EXISTS '$DB_USER'@'$DB_HOST' IDENTIFIED BY '$DB_PASS';"
    mysql -u root -p -e "GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'$DB_HOST';"
    mysql -u root -p -e "FLUSH PRIVILEGES;"

    print_success "Base de données configurée!"
}

# Configuration de l'email
setup_email() {
    print_info "Configuration de l'email..."

    echo "Serveur SMTP (ex: smtp.gmail.com):"
    read -r MAIL_HOST

    echo "Port SMTP (défaut: 587):"
    read -r MAIL_PORT
    MAIL_PORT=${MAIL_PORT:-587}

    echo "Username SMTP:"
    read -r MAIL_USERNAME

    echo "Password SMTP:"
    read -rs MAIL_PASSWORD
    echo

    echo "Email d'expédition:"
    read -r MAIL_FROM

    MAIL_HOST_GLOBAL=$MAIL_HOST
    MAIL_PORT_GLOBAL=$MAIL_PORT
    MAIL_USERNAME_GLOBAL=$MAIL_USERNAME
    MAIL_PASSWORD_GLOBAL=$MAIL_PASSWORD
    MAIL_FROM_GLOBAL=$MAIL_FROM
}

# Installation de l'application
install_application() {
    print_info "Installation de l'application..."

    # Installer les dépendances Composer
    print_info "Installation des dépendances PHP..."
    composer install --no-dev --optimize-autoloader
    print_success "Dépendances PHP installées!"

    # Installer les dépendances NPM
    print_info "Installation des dépendances JavaScript..."
    npm install
    print_success "Dépendances JavaScript installées!"

    # Copier le fichier .env
    if [ ! -f .env ]; then
        cp .env.example .env
        print_success "Fichier .env créé!"
    fi

    # Générer la clé d'application
    php artisan key:generate
    print_success "Clé d'application générée!"

    # Mettre à jour le fichier .env
    sed -i "s/DB_DATABASE=.*/DB_DATABASE=$DB_NAME/" .env
    sed -i "s/DB_USERNAME=.*/DB_USERNAME=$DB_USER/" .env
    sed -i "s/DB_PASSWORD=.*/DB_PASSWORD=$DB_PASS/" .env
    sed -i "s/DB_HOST=.*/DB_HOST=$DB_HOST/" .env

    sed -i "s/MAIL_HOST=.*/MAIL_HOST=$MAIL_HOST_GLOBAL/" .env
    sed -i "s/MAIL_PORT=.*/MAIL_PORT=$MAIL_PORT_GLOBAL/" .env
    sed -i "s/MAIL_USERNAME=.*/MAIL_USERNAME=$MAIL_USERNAME_GLOBAL/" .env
    sed -i "s/MAIL_PASSWORD=.*/MAIL_PASSWORD=$MAIL_PASSWORD_GLOBAL/" .env
    sed -i "s/MAIL_FROM_ADDRESS=.*/MAIL_FROM_ADDRESS=$MAIL_FROM_GLOBAL/" .env

    # Exécuter les migrations
    print_info "Création des tables de la base de données..."
    php artisan migrate --force
    print_success "Tables créées!"

    # Exécuter les seeders
    print_info "Chargement des données initiales..."
    php artisan db:seed --force
    print_success "Données chargées!"

    # Compiler les assets
    print_info "Compilation des assets..."
    npm run build
    print_success "Assets compilés!"

    # Optimiser pour la production
    print_info "Optimisation de l'application..."
    php artisan config:cache
    php artisan route:cache
    php artisan view:cache
    print_success "Application optimisée!"

    # Définir les permissions
    print_info "Configuration des permissions..."
    chmod -R 775 storage bootstrap/cache
    print_success "Permissions configurées!"
}

# Créer un compte administrateur
create_admin_account() {
    print_info "Création du compte administrateur..."

    echo "Nom de l'administrateur:"
    read -r ADMIN_NAME

    echo "Email de l'administrateur:"
    read -r ADMIN_EMAIL

    echo "Mot de passe de l'administrateur:"
    read -rs ADMIN_PASSWORD
    echo

    php artisan tinker --execute="
        \$user = App\\Models\\User::create([
            'name' => '$ADMIN_NAME',
            'email' => '$ADMIN_EMAIL',
            'password' => bcrypt('$ADMIN_PASSWORD'),
            'email_verified_at' => now()
        ]);
        echo 'Admin créé: ' . \$user->email;
    "

    print_success "Compte administrateur créé!"
}

# Afficher le résumé
show_summary() {
    echo -e "${GREEN}"
    echo "╔════════════════════════════════════════════════════════════╗"
    echo "║                                                            ║"
    echo "║           ✅ Installation terminée avec succès! ✅         ║"
    echo "║                                                            ║"
    echo "╚════════════════════════════════════════════════════════════╝"
    echo -e "${NC}"

    echo ""
    print_info "📋 Informations importantes:"
    echo ""
    echo "  🌐 URL: http://localhost:8000"
    echo "  👤 Admin Email: $ADMIN_EMAIL"
    echo "  📧 Email configuré: $MAIL_FROM_GLOBAL"
    echo "  🗄️  Base de données: $DB_NAME"
    echo ""
    print_info "🚀 Pour démarrer l'application:"
    echo ""
    echo "  php artisan serve"
    echo ""
    print_info "📚 Documentation complète:"
    echo ""
    echo "  README.md"
    echo "  INSTALLATION_GUIDE.md"
    echo ""
    print_warning "N'oubliez pas de:"
    echo ""
    echo "  1. Configurer votre serveur web (Nginx/Apache)"
    echo "  2. Obtenir un certificat SSL"
    echo "  3. Configurer les tâches cron"
    echo "  4. Former votre équipe"
    echo ""
}

# Fonction principale
main() {
    print_header

    # Vérifier les prérequis
    check_prerequisites

    # Configuration de la base de données
    setup_database

    # Configuration de l'email
    setup_email

    # Installation de l'application
    install_application

    # Créer le compte admin
    create_admin_account

    # Afficher le résumé
    show_summary

    print_success "🎉 Votre système de réservation est prêt à l'emploi!"
}

# Exécuter le script
main
