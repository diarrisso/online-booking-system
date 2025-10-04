# 🏥 Online Booking System - Système de Réservation Médical

Un système de réservation moderne et élégant pour cabinets médicaux et cliniques, construit avec Laravel et Vue.js.

![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?style=flat&logo=laravel)
![Vue.js](https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=flat&logo=vue.js)
![License](https://img.shields.io/badge/license-MIT-blue.svg)

## ✨ Fonctionnalités

### Pour les Patients
- ✅ Réservation de rendez-vous en ligne (processus en 3 étapes)
- ✅ Gestion du profil personnel
- ✅ Historique des rendez-vous
- ✅ Confirmation par email
- ✅ Gestion des assurances
- ✅ Création de profils familiaux
- 🚧 Upload/Download de documents médicaux (en développement)
- 🚧 Rappels automatiques par email/SMS (en développement)

### Pour les Médecins/Personnel
- 🚧 Panel d'administration complet (en développement)
- 🚧 Gestion des créneaux horaires (en développement)
- 🚧 Vue d'ensemble des rendez-vous (en développement)
- 🚧 Gestion des patients (en développement)
- 🚧 Rapports et statistiques (en développement)

### Technique
- 🔒 Authentification sécurisée
- 📧 Notifications par email
- 🗄️ Base de données optimisée avec indexes
- 🔄 Prévention des doubles réservations (race condition handling)
- 📱 Interface responsive
- 🌐 Support multi-assurances
- 🎨 UI moderne avec Tailwind CSS et shadcn/vue

## 📋 Prérequis

- PHP >= 8.1
- Composer
- Node.js >= 18.x
- NPM ou Yarn
- MySQL >= 8.0 ou PostgreSQL >= 13
- Serveur SMTP (pour les emails)

## 🚀 Installation

### 1. Cloner le repository

```bash
git clone https://github.com/votre-username/online-booking-system.git
cd online-booking-system
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Installer les dépendances JavaScript

```bash
npm install
```

### 4. Configuration de l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

### 5. Configurer la base de données

Éditez le fichier `.env` avec vos informations de base de données :

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=online_booking
DB_USERNAME=votre_username
DB_PASSWORD=votre_password
```

### 6. Configurer l'email

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=votre_username
MAIL_PASSWORD=votre_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@votre-clinique.com
MAIL_FROM_NAME="${APP_NAME}"
```

### 7. Exécuter les migrations et seeders

```bash
php artisan migrate --seed
```

### 8. Compiler les assets

**Pour le développement:**
```bash
npm run dev
```

**Pour la production:**
```bash
npm run build
```

### 9. Démarrer le serveur

```bash
php artisan serve
```

L'application sera accessible sur: http://localhost:8000

## 🔧 Configuration Avancée

### Laravel Telescope (Debugging)

Laravel Telescope est installé pour le monitoring en développement :

```bash
php artisan telescope:install
php artisan migrate
```

Accédez à Telescope sur: http://localhost:8000/telescope

### Queue Workers (pour les emails asynchrones)

Pour améliorer les performances, configurez les queues :

```env
QUEUE_CONNECTION=database
```

Puis lancez le worker :

```bash
php artisan queue:work
```

### Scheduler (pour les rappels automatiques)

Ajoutez à votre crontab :

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## 📁 Structure du Projet

```
├── app/
│   ├── Http/Controllers/
│   │   └── Api/
│   │       ├── Auth/
│   │       │   └── Appointment/
│   │       │       └── AppointmentController.php
│   │       ├── PatientProfileController.php
│   │       └── Settings/
│   ├── Models/
│   │   ├── Appointment.php
│   │   ├── Patient.php
│   │   ├── Doctor.php
│   │   ├── TimeSlot.php
│   │   └── Insurance.php
│   ├── Mail/
│   │   └── AppointmentConfirmationMail.php
│   └── Mcp/  (Model Context Protocol - pour IA)
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── js/
│   │   ├── components/
│   │   ├── pages/
│   │   │   └── auth/
│   │   │       └── appointments/
│   │   └── layouts/
│   └── views/
│       └── emails/
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── settings.php
└── tests/
```

## 🎯 Utilisation

### Créer un compte patient

1. Accédez à http://localhost:8000/register
2. Remplissez le formulaire d'inscription
3. Vérifiez votre email pour confirmer votre compte

### Réserver un rendez-vous

1. Connectez-vous à votre compte
2. Accédez à "Nouveau Rendez-vous"
3. Suivez le processus en 3 étapes :
   - **Étape 1** : Sélectionnez le type de rendez-vous et l'assurance
   - **Étape 2** : Choisissez la date et le créneau horaire
   - **Étape 3** : Confirmez les détails et validez
4. Vous recevrez un email de confirmation

### Gérer votre profil

1. Accédez à "Paramètres" > "Profil"
2. Mettez à jour vos informations personnelles
3. Gérez vos assurances
4. Ajoutez des membres de votre famille

## 🧪 Tests

Exécuter les tests :

```bash
php artisan test
```

Tests avec couverture :

```bash
php artisan test --coverage
```

## 🔒 Sécurité

- ✅ Protection CSRF activée
- ✅ Validation des données côté serveur
- ✅ Authentification sécurisée avec hashing de mots de passe
- ✅ Protection contre les doubles réservations (race conditions)
- ✅ Vérification d'autorisation pour les actions sensibles
- ✅ Soft deletes pour la traçabilité

## 📊 Performance

### Optimisations implémentées

- Index de base de données sur les colonnes fréquemment recherchées
- Eager loading des relations pour éviter le problème N+1
- Mise en cache des données fréquemment utilisées
- Assets minifiés en production
- Lazy loading des composants Vue.js

### Recommandations pour la production

```bash
# Optimiser l'autoloader
composer install --optimize-autoloader --no-dev

# Mettre en cache les configurations
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimiser les assets
npm run build
```

## 🚧 Fonctionnalités en Développement

- [ ] Panel d'administration complet
- [ ] Upload/Download de documents patients
- [ ] Rappels automatiques par SMS
- [ ] Système de paiement en ligne
- [ ] Génération de factures
- [ ] Historique médical détaillé
- [ ] Téléconsultation
- [ ] Multi-langue (FR/DE/EN)
- [ ] Dark mode
- [ ] Application mobile

## 🤝 Contribution

Les contributions sont les bienvenues ! Veuillez suivre ces étapes :

1. Fork le projet
2. Créez votre branche (`git checkout -b feature/AmazingFeature`)
3. Commit vos changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrez une Pull Request

## 📝 Changelog

### Version 0.2.0 (En cours)
- ✅ Correction des bugs critiques (emails hardcodés, données hardcodées)
- ✅ Amélioration du système d'annulation de rendez-vous
- ✅ Ajout de la documentation complète
- ✅ Intégration MCP pour IA
- 🚧 Panel d'administration
- 🚧 Système de documents

### Version 0.1.0 (Initial)
- ✅ Système de réservation de base
- ✅ Authentification
- ✅ Gestion des patients
- ✅ Notifications email

## 📄 License

Ce projet est sous licence MIT. Voir le fichier [LICENSE](LICENSE) pour plus de détails.

## 👥 Auteurs

- **Votre Nom** - *Travail initial*

## 🙏 Remerciements

- Laravel Framework
- Vue.js
- Tailwind CSS
- shadcn/vue
- Tous les contributeurs open source

## 📞 Support

Pour toute question ou support :

- 📧 Email: support@votre-clinique.com
- 📚 Documentation: [docs.votre-clinique.com](https://docs.votre-clinique.com)
- 🐛 Issues: [GitHub Issues](https://github.com/votre-username/online-booking-system/issues)

---

Développé avec ❤️ pour les professionnels de santé
