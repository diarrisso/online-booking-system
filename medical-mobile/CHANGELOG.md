# Changelog - Application Mobile Cabinet Médical

Toutes les modifications notables de ce projet seront documentées dans ce fichier.

Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/),
et ce projet adhère au [Semantic Versioning](https://semver.org/).

## [1.2.0] - 2025-10-23

### 🎨 Phase 3 - Polish Features

#### Ajouté

##### 📱 Notifications Push
- Service de notifications complet (`notificationService.ts`)
- Enregistrement des tokens Expo Push
- Gestion des permissions iOS/Android
- Planification de notifications locales
- Rappels automatiques de rendez-vous (24h avant)
- Notifications pour nouveaux documents
- Gestion des badges
- Écran de paramètres des notifications avec :
  - Activation/désactivation globale
  - Préférences par type de notification
  - Bouton de test de notification
  - Statut en temps réel
- Persistance des préférences dans AsyncStorage

##### 👆 Authentification Biométrique
- Service biométrique complet (`biometricService.ts`)
- Support Touch ID, Face ID, Empreinte digitale, Iris
- Détection automatique du type de biométrie disponible
- Vérification de disponibilité matérielle
- Vérification d'inscription biométrique
- Écran de paramètres biométriques avec :
  - Activation/désactivation
  - Test d'authentification
  - Messages d'erreur détaillés
  - Informations de sécurité
- Intégration dans l'écran de connexion :
  - Bouton de connexion rapide avec biométrie
  - Affichage de l'email sauvegardé
  - Séparateur visuel "ou"
  - Authentification automatique réussie
- Gestion des cas d'erreur (pas disponible, pas inscrit)
- Préférence utilisateur sauvegardée dans AsyncStorage

##### 🌍 Support Multi-Langue (i18n)
- Configuration i18next avec react-i18next
- Support de 3 langues :
  - 🇫🇷 Français (défaut)
  - 🇩🇪 Allemand
  - 🇬🇧 Anglais
- 600+ clés de traduction par langue
- Traduction complète de :
  - Éléments UI communs
  - Écrans d'authentification
  - Gestion des rendez-vous
  - Documents médicaux
  - Profil utilisateur
  - Tous les paramètres
  - Messages d'erreur
- Écran de sélection de langue avec :
  - Drapeaux visuels
  - Noms natifs des langues
  - Indicateur de langue actuelle
  - Changement instantané
- Détection automatique de la langue système
- Sauvegarde dans AsyncStorage avec fallback
- Persistance de la préférence utilisateur

##### 🌙 Système de Thèmes et Mode Sombre
- Palette de couleurs complète (light/dark)
- Context React pour gestion du thème
- 3 modes de thème :
  - ☀️ Mode clair (jour)
  - 🌙 Mode sombre (nuit)
  - 📱 Automatique (système)
- Écran de paramètres de thème avec :
  - Sélecteur visuel de thème
  - Aperçu en direct
  - Badge indicateur mode sombre
  - Informations sur les avantages
- Détection automatique du thème système
- Mise à jour en temps réel
- Transitions fluides entre thèmes
- Support complet OLED pour économie batterie
- Sauvegarde dans AsyncStorage

##### ⚙️ Améliorations de l'Écran Profil
- Nouveau menu Paramètres organisé :
  - Changer le mot de passe
  - Notifications
  - Authentification biométrique
  - Langue
  - Thème
- Navigation fluide vers tous les sous-menus
- Icônes de navigation cohérentes

#### Modifié
- `App.tsx` : Ajout ThemeProvider et initialisation i18n
- `ProfileScreen.tsx` : Menu Paramètres enrichi
- `LoginScreen.tsx` : Intégration authentification biométrique
- Navigation : Ajout de 4 nouveaux écrans de paramètres

#### Dépendances Ajoutées
```json
{
  "expo-notifications": "~0.29.14",
  "expo-device": "~7.0.2",
  "expo-constants": "~17.0.3",
  "expo-local-authentication": "~15.0.0",
  "i18next": "^24.0.7",
  "react-i18next": "^16.0.11"
}
```

#### Documentation
- `PHASE3_REPORT.md` : Rapport complet Phase 3 (4500+ lignes)
- Mise à jour README.md avec fonctionnalités Phase 3
- Mise à jour MOBILE_APP_STATUS.md

---

## [1.0.0] - 2025-10-23

### 🎉 Version Initiale

#### Ajouté

##### 🔐 Authentification
- Écran de connexion avec email/mot de passe
- Écran d'inscription pour nouveaux patients
- Gestion automatique du token Sanctum avec AsyncStorage
- Intercepteur Axios pour injection automatique du token
- Déconnexion automatique sur erreur 401 (Unauthorized)
- Persistance de la session (rechargement automatique au démarrage)

##### 📅 Gestion des Rendez-vous
- Écran de liste des rendez-vous avec filtres (à venir / passés)
- Écran de détail d'un rendez-vous
- Affichage des informations du médecin
- Badge de statut avec couleurs (pending, confirmed, completed, cancelled, etc.)
- Annulation de rendez-vous (fonctionnalité backend prête)
- Pull-to-refresh pour actualiser la liste
- Support React Query pour cache et synchronisation

##### 📄 Documents Médicaux
- **Service documentService.ts** : Gestion complète des documents
  - Liste des documents patients (prescriptions, certificats, résultats de labo, factures)
  - Téléchargement de documents (PDF, images)
  - Statistiques de documents
  - Support pour prescriptions, certificats médicaux, factures
- **Écran DocumentsScreen** : Liste avec filtres par catégorie
  - Filtres : Tous, Ordonnances, Rapports, Résultats, Factures
  - Icônes emoji par catégorie
  - Affichage de la taille et date des documents
  - Pull-to-refresh
- **Écran DocumentDetailScreen** : Détail et téléchargement
  - Affichage des métadonnées (nom, taille, type, date)
  - Téléchargement sécurisé avec authentification Bearer
  - Partage via Share Sheet iOS/Android (expo-sharing)
  - Gestion des erreurs de téléchargement

##### 👤 Profil Patient
- Affichage des informations personnelles
- Affichage des données médicales (groupe sanguin, allergies)
- Bouton de déconnexion

##### 🧭 Navigation
- **Bottom Tab Navigator** : Navigation principale par onglets
  - Onglet Rendez-vous (📅)
  - Onglet Documents (📄)
  - Onglet Profil (👤)
- **Stack Navigator** : Navigation pour les détails
  - AppointmentDetail
  - DocumentDetail
- Séparation Auth Stack / App Stack basée sur l'état d'authentification
- Design moderne avec couleurs cohérentes (Primary: #3b82f6)

##### 🎨 UI/UX
- Design moderne et professionnel
- États de chargement (ActivityIndicator)
- États vides avec messages informatifs et emojis
- Pull-to-refresh sur toutes les listes
- Cards avec ombres (shadowColor, elevation)
- Typographie cohérente
- Formulaires avec validation côté client
- Clavier adaptatif (KeyboardAvoidingView)
- ScrollView pour tous les formulaires

##### 🔧 Architecture & Configuration
- **TypeScript** : Typage fort pour tous les composants
- **Zustand** : State management pour l'authentification
- **React Query (TanStack Query)** : Data fetching, cache, synchronisation
- **Axios** : HTTP client avec intercepteurs
- **AsyncStorage** : Persistance locale (token, user, patient)
- **Expo FileSystem** : Gestion des téléchargements
- **Expo Sharing** : Partage de fichiers
- Structure de dossiers claire et modulaire

##### 📦 Services API
- `authService.ts` : Login, Register, Logout, Me, RefreshToken
- `appointmentService.ts` : Liste, détail, annulation
- `profileService.ts` : Récupération et mise à jour du profil
- `documentService.ts` : Documents, prescriptions, certificats, factures
- `apiClient.ts` : Configuration Axios centralisée avec intercepteurs

##### 🔄 Types TypeScript
- Types complets synchronisés avec l'API Laravel
- User, Patient, Doctor, Appointment, PatientDocument, etc.
- Types de réponses API (ApiResponse, PaginatedResponse)
- Types de requêtes (LoginRequest, RegisterRequest)
- Énumérations (AppointmentStatus, DocumentCategory)

#### 🔧 Dépendances installées
```json
{
  "@react-navigation/native": "^7.1.18",
  "@react-navigation/native-stack": "^7.5.0",
  "@react-navigation/bottom-tabs": "^6.6.1",
  "@tanstack/react-query": "^5.90.5",
  "@react-native-async-storage/async-storage": "^2.2.0",
  "axios": "^1.12.2",
  "expo": "~54.0.18",
  "expo-file-system": "^17.0.1",
  "expo-sharing": "^12.0.1",
  "react": "19.1.0",
  "react-native": "0.81.5",
  "react-native-safe-area-context": "^5.6.1",
  "react-native-screens": "^4.18.0",
  "zustand": "^5.0.8"
}
```

#### 📚 Documentation
- README.md complet avec instructions d'installation
- Documentation de l'architecture
- Exemples de configuration
- Liste des comptes de test
- Guide de débogage

---

## [1.1.0] - 2025-10-23 - Phase 2

### 🎉 Phase 2 Complète

#### ✅ Ajouté

##### 📅 Prise de Rendez-vous
- **Écran BookAppointmentScreen** : Workflow complet en 4 étapes
- **Étape 1** : Sélection du médecin (liste avec avatars et spécialisation)
- **Étape 2** : Sélection de la date (calendrier react-native-calendars)
- **Étape 3** : Sélection du créneau horaire (créneaux disponibles uniquement)
- **Étape 4** : Saisie du motif de consultation
- **Récapitulatif** : Card avec toutes les informations
- **Confirmation** : Création du rendez-vous avec feedback
- **Bouton** dans AppointmentsScreen (vert, bien visible)
- Validation à chaque étape
- États de loading et messages d'erreur
- Invalidation du cache React Query après création
- Retour automatique après succès

##### ✏️ Édition du Profil Patient
- **Écran EditProfileScreen** : Formulaire complet d'édition
- **Section Informations Personnelles** : Prénom, Nom, Téléphone, Date de naissance, Genre
- **Section Adresse** : Adresse, Code postal, Ville, Pays
- **Section Informations Médicales** : Groupe sanguin, Allergies
- Pré-remplissage avec données existantes
- Validation côté client (champs obligatoires)
- Boutons de genre stylisés (Masculin/Féminin/Autre)
- Hints contextuels (format de date, exemples)
- Update du Zustand store après succès
- KeyboardAvoidingView pour iOS
- Gestion complète des erreurs (422, 401, etc.)

##### 🔒 Changement de Mot de Passe
- **Écran ChangePasswordScreen** : Interface sécurisée
- **3 champs** : Mot de passe actuel, Nouveau, Confirmation
- **Toggle show/hide** pour chaque champ (icône 👁️)
- **Indicateur de force du mot de passe** :
  - Barre de progression visuelle
  - Couleurs : Rouge (faible) → Orange (moyen) → Vert (fort)
  - Texte descriptif
- Box d'information sur la sécurité (en haut)
- Validation robuste (min 8 caractères, correspondance)
- Service `authService.changePassword()` ajouté
- Alerte de succès et retour automatique

##### 🧭 Navigation
- Routes ajoutées : `BookAppointment`, `EditProfile`, `ChangePassword`
- Connexion des boutons dans ProfileScreen
- Arborescence complète : 13 écrans fonctionnels

#### 📦 Dépendances
- `react-native-calendars` : ^1.1313.0 (calendrier de sélection de date)

#### 🎨 Améliorations UI/UX
- Design pattern multi-étapes pour la prise de RDV
- Formulaires avec sections bien séparées
- Labels clairs avec * pour les champs obligatoires
- Hints contextuels partout
- Boutons d'action cohérents (Vert pour sauver, Blanc pour annuler)
- Disabled states clairs pendant les mutations
- Messages de succès/erreur professionnels

#### 📊 Statistiques Phase 2
- **3 nouveaux écrans** créés (~1,130 lignes)
- **4 fichiers** modifiés (~115 lignes)
- **1 nouveau package** installé
- **5 nouveaux endpoints API** utilisés
- **Temps de développement** : ~5.5h

---

## [À venir - v1.2.0] - Phase 3

### Planifié

#### Fonctionnalités
- [ ] Notifications push (Expo Notifications)
- [ ] Authentification biométrique (Touch ID / Face ID)
- [ ] Support multi-langue (FR/DE/EN avec i18next)
- [ ] Mode sombre (Dark Mode)

#### Qualité & Tests
- [ ] Tests unitaires (Jest + React Native Testing Library)
- [ ] Tests E2E (Detox)
- [ ] Coverage minimum 70%

#### Déploiement
- [ ] Configuration EAS Build (eas.json)
- [ ] Build de développement iOS/Android
- [ ] Build production pour TestFlight
- [ ] Build production pour Google Play Internal Testing
- [ ] Mise en place CI/CD (GitHub Actions)

---

**Généré avec Claude Code**
**Dernière mise à jour:** 2025-10-23
