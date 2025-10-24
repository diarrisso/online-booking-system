# 📱 Cabinet Médical - Application Mobile

Application mobile React Native pour la gestion de cabinet médical. Permet aux patients de gérer leurs rendez-vous, consulter leurs documents médicaux et mettre à jour leur profil.

## 🚀 Technologies

- **React Native** (via Expo)
- **TypeScript** - Typage fort
- **React Navigation 6** - Navigation
- **Zustand** - State management
- **React Query (TanStack Query)** - Data fetching & caching
- **Axios** - HTTP client
- **AsyncStorage** - Local storage
- **Laravel Sanctum** - Authentication

## 📋 Prérequis

- Node.js 18+
- npm ou yarn
- Expo Go app sur votre téléphone (pour tester)
- Laravel backend en cours d'exécution sur `http://localhost:8000`

## 🛠️ Installation

```bash
# Installer les dépendances
npm install

# Démarrer le serveur de développement
npm start

# Ou lancer directement sur une plateforme
npm run android  # Android
npm run ios      # iOS (macOS uniquement)
npm run web      # Web
```

## ⚙️ Configuration

### URL de l'API

Modifiez l'URL de votre backend Laravel dans `src/constants/config.ts` :

```typescript
export const API_BASE_URL = __DEV__
  ? 'http://localhost:8000/api/mobile'  // Développement
  : 'https://votre-domaine.com/api/mobile';  // Production
```

### Pour Android avec émulateur

Si vous utilisez l'émulateur Android, utilisez `http://10.0.2.2:8000/api/mobile` au lieu de `localhost`.

## 📱 Fonctionnalités implémentées

### ✅ Authentification
- [x] Connexion (email + mot de passe)
- [x] Inscription nouveau patient
- [x] Gestion token Sanctum avec AsyncStorage
- [x] Déconnexion
- [x] Gestion automatique de la session (401 Unauthorized)

### ✅ Rendez-vous
- [x] Liste des rendez-vous (à venir / passés)
- [x] Détail d'un rendez-vous
- [x] Annulation de rendez-vous (avec politique 24h)
- [x] Filtres par statut
- [x] Pull-to-refresh
- [x] Navigation par onglets (Bottom Tabs)

### ✅ Documents Médicaux
- [x] Liste de tous les documents (prescriptions, certificats, résultats, factures)
- [x] Filtres par catégorie
- [x] Détail d'un document
- [x] Téléchargement de documents
- [x] Partage de documents (share sheet iOS/Android)
- [x] Visualisation des métadonnées (taille, type, date)

### ✅ Profil Patient
- [x] Affichage des informations personnelles
- [x] Affichage des données médicales (groupe sanguin, allergies)
- [x] Déconnexion

### ✅ Navigation & UX
- [x] Bottom Tab Navigator (Rendez-vous, Documents, Profil)
- [x] Stack Navigator pour les détails
- [x] Gestion du loading state
- [x] Gestion des états vides
- [x] Pull-to-refresh sur toutes les listes

### 🔄 En développement (Phase 2)
- [ ] Prise de rendez-vous (sélection médecin + créneau)
- [ ] Modification du profil patient
- [ ] Changement de mot de passe
- [ ] Notifications push (Expo Notifications)
- [ ] Authentification biométrique (Touch ID / Face ID)
- [ ] Support multi-langue (FR/DE/EN avec i18next)
- [ ] Mode sombre (Dark Mode)
- [ ] Tests automatisés (Jest + React Testing Library)
- [ ] Build production (EAS Build)

## 📁 Structure du projet

```
medical-mobile/
├── src/
│   ├── components/        # Composants réutilisables
│   ├── constants/         # Configuration et constantes
│   ├── navigation/        # React Navigation setup
│   ├── screens/          # Écrans de l'application
│   │   ├── auth/         # Login, Register
│   │   ├── appointments/ # Liste et détail rendez-vous
│   │   └── profile/      # Profil patient
│   ├── services/         # Services API (axios)
│   ├── store/            # Zustand stores (auth)
│   ├── types/            # TypeScript types & interfaces
│   └── utils/            # Utilitaires
├── assets/               # Images, fonts, etc.
├── App.tsx              # Point d'entrée
└── package.json
```

## 🔐 Authentification

L'application utilise **Laravel Sanctum** pour l'authentification:

1. Login/Register retourne un token
2. Token stocké dans AsyncStorage
3. Token ajouté automatiquement aux requêtes via Axios interceptor
4. Si 401 (Unauthorized), déconnexion automatique

### Comptes de test

Utilisez les comptes de test du backend Laravel:

```
Email: patient@cabinet.com
Mot de passe: Patient@123
```

## 🎨 Design System

### Couleurs principales
- **Primary**: `#3b82f6` (Bleu)
- **Success**: `#10b981` (Vert)
- **Warning**: `#f59e0b` (Orange)
- **Danger**: `#ef4444` (Rouge)
- **Gray**: `#6b7280`

### Typographie
- **Titre**: 24-32px, Bold
- **Sous-titre**: 18px, Semi-bold
- **Corps**: 14-16px, Regular
- **Petit**: 12px

## 🧪 Tests

```bash
# Lancer les tests (à venir)
npm test

# Tests E2E avec Detox (à venir)
npm run test:e2e
```

## 📦 Build & Déploiement

### Build de développement

```bash
# Build Android (APK)
eas build --platform android --profile development

# Build iOS (IPA)
eas build --platform ios --profile development
```

### Build de production

```bash
# Android (Google Play)
eas build --platform android --profile production

# iOS (App Store / TestFlight)
eas build --platform ios --profile production
```

## 🐛 Débogage

### Logs

```bash
# Voir les logs React Native
npx react-native log-android  # Android
npx react-native log-ios      # iOS
```

### Outils de développement

- **React Native Debugger**
- **Flipper** (recommandé)
- **Expo DevTools** (dans le navigateur)

## 📚 Documentation API

L'API backend est documentée avec Swagger:
- URL: `http://localhost:8000/api/documentation`
- Format: OpenAPI 3.0

## 🤝 Contribution

1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit (`git commit -m 'Add some AmazingFeature'`)
4. Push (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est sous licence MIT.

## 🔗 Liens utiles

- [Documentation React Native](https://reactnative.dev/)
- [Documentation Expo](https://docs.expo.dev/)
- [React Navigation](https://reactnavigation.org/)
- [React Query](https://tanstack.com/query/latest)
- [Zustand](https://github.com/pmndrs/zustand)

---

**Dernière mise à jour:** 2025-10-22
**Version:** 1.0.0
**Généré avec Claude Code**
