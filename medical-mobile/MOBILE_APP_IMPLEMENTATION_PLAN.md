# Plan d'Implémentation - Application Mobile
**Date:** 25 Octobre 2025
**Objectif:** Aligner les fonctionnalités mobile avec l'application web

---

## ✅ Problèmes Résolus

### 1. Mise à jour du profil ne fonctionne pas
**Status:** ✅ RÉSOLU
**Fix:** ProfileController modifié pour accepter `first_name` et `last_name` au lieu de `name`
**Fichiers:** `app/Http/Controllers/Api/Mobile/ProfileController.php:88-149`

### 2. Pas de créneaux disponibles en Octobre 2025
**Status:** ✅ RÉSOLU
**Solution:** Seeder créé et exécuté
**Résultat:** 15,824 créneaux générés pour tous les médecins (8h-12h, 14h-18h, lun-ven)
**Fichier:** `database/seeders/October2025TimeSlotsSeeder.php`

---

## 🔧 Fonctionnalités à Implémenter

### Priorité 1: Messaging (Communication Patient-Docteur)

**Routes API à créer:**
```
POST   /api/mobile/v1/messages           - Envoyer message
GET    /api/mobile/v1/messages           - Liste conversations
GET    /api/mobile/v1/messages/{id}      - Conversation spécifique
GET    /api/mobile/v1/messages/doctors   - Liste médecins disponibles
POST   /api/mobile/v1/messages/{id}/read - Marquer comme lu
GET    /api/mobile/v1/messages/unread    - Nombre non lus
```

**Controller:** `app/Http/Controllers/Api/Mobile/MessageController.php`
**Model existant:** `app/Models/Message.php`
**Référence web:** `app/Http/Controllers/Api/Settings/MessageController.php`

**Frontend mobile à créer:**
- `src/screens/messages/MessagesListScreen.tsx` - Liste conversations
- `src/screens/messages/ConversationScreen.tsx` - Chat avec un médecin
- `src/screens/messages/NewMessageScreen.tsx` - Nouveau message
- `src/services/messageService.ts` - API calls
- `src/types/api.types.ts` - Ajouter Message type

---

### Priorité 2: Video Conférence

**Routes API à créer:**
```
GET    /api/mobile/v1/video-conferences          - Liste conférences
GET    /api/mobile/v1/video-conferences/upcoming - Prochaines conférences
GET    /api/mobile/v1/video-conferences/{id}     - Détails conférence
GET    /api/mobile/v1/video-conferences/{id}/join - Rejoindre
```

**Controller:** `app/Http/Controllers/Api/Mobile/VideoConferenceController.php`
**Model existant:** `app/Models/VideoConference.php`
**Référence web:** `app/Http/Controllers/Api/Settings/VideoConferenceController.php`

**Frontend mobile à créer:**
- `src/screens/video/VideoConferencesListScreen.tsx`
- `src/screens/video/VideoRoomScreen.tsx`
- `src/services/videoConferenceService.ts`

**Dépendances:**
- `@daily-co/react-native-daily-js` (si Daily.co utilisé côté web)
- ou `react-native-webrtc` pour solution custom

---

### Priorité 3: Membres de la Famille

**Routes API à créer:**
```
GET    /api/mobile/v1/family-members        - Liste membres
POST   /api/mobile/v1/family-members        - Ajouter membre
PUT    /api/mobile/v1/family-members/{id}   - Modifier membre
DELETE /api/mobile/v1/family-members/{id}   - Supprimer membre
POST   /api/mobile/v1/appointments/family   - RDV pour membre famille
```

**Controller:** `app/Http/Controllers/Api/Mobile/FamilyMemberController.php`
**Model existant:** `app/Models/FamilyMember.php`
**Référence web:** `app/Http/Controllers/Patient/PatientDashboardController.php:addFamilyMember`

**Frontend mobile à créer:**
- `src/screens/family/FamilyMembersListScreen.tsx`
- `src/screens/family/AddFamilyMemberScreen.tsx`
- `src/screens/family/EditFamilyMemberScreen.tsx`
- `src/screens/appointments/BookForFamilyScreen.tsx` (variation de BookAppointmentScreen)
- `src/services/familyService.ts`

---

### Priorité 4: Photo de Profil

**Route API à ajouter:**
```
POST   /api/mobile/v1/profile/photo         - Upload photo
DELETE /api/mobile/v1/profile/photo         - Supprimer photo
```

**Controller:** Modifier `ProfileController.php` existant
**Storage:** Utiliser Laravel storage + symlink public
**Validation:** Max 2MB, formats: jpg, jpeg, png

**Frontend mobile à créer:**
- `src/screens/profile/ChangePhotoScreen.tsx`
- Intégrer `expo-image-picker`
- Prévisualisation avant upload
- Crop/resize optionnel

**Dépendances:**
```bash
npx expo install expo-image-picker
npx expo install expo-file-system
```

---

### Priorité 5: Annulation Rendez-vous avec Email

**Existant:**
- Route: `POST /api/mobile/v1/appointments/{id}/cancel`
- Controller: `AppointmentController.php`

**À ajouter:**
1. Email notification lors de l'annulation
2. Créer Mailable: `app/Mail/AppointmentCancelled.php`
3. Template: `resources/views/emails/appointments/cancelled.blade.php`
4. Ajouter dispatch dans `AppointmentController::cancel()`

**Frontend mobile:**
- Ajouter bouton "Annuler RDV" dans AppointmentDetailsScreen
- Confirmation dialog avant annulation
- Toast success après annulation

---

## 📁 Structure Maintenable

### Service Layer (Backend)
Créer des services réutilisables:

```php
app/Services/
├── AppointmentService.php    // Logique métier rendez-vous
├── MessageService.php         // Logique messaging
├── VideoConferenceService.php // Logique vidéo
├── FamilyMemberService.php    // Logique famille
└── NotificationService.php    // Emails/SMS/Push
```

**Avantages:**
- Controllers légers (routing uniquement)
- Logique métier testable
- Réutilisation web + mobile
- Maintenance facilitée

### Frontend Services (Mobile)
Structure déjà établie:

```
src/services/
├── apiClient.ts              ✅ Base axios client
├── authService.ts            ✅ Authentication
├── appointmentService.ts     ✅ Appointments
├── documentService.ts        ✅ Documents
├── profileService.ts         ✅ Profile
├── messageService.ts         ⏳ À créer
├── videoConferenceService.ts ⏳ À créer
└── familyService.ts          ⏳ À créer
```

### Composants Réutilisables (Mobile)
Créer composants communs:

```
src/components/
├── common/
│   ├── Avatar.tsx           // Photo profil
│   ├── Badge.tsx            // Notifications
│   ├── Card.tsx             // Container
│   └── EmptyState.tsx       // États vides
├── messaging/
│   ├── MessageBubble.tsx    // Bulle message
│   ├── ConversationItem.tsx // Item liste
│   └── TypingIndicator.tsx  // Indicateur frappe
├── video/
│   ├── VideoPreview.tsx     // Miniature
│   └── ParticipantView.tsx  // Vue participant
└── family/
    └── FamilyMemberCard.tsx // Card membre
```

---

## 🗺️ Navigation à Étendre

**Modifier:** `src/navigation/AppNavigator.tsx`

Ajouter écrans dans TabNavigator:
```typescript
<Tab.Screen
  name="Messages"
  component={MessagesStack}
  options={{ tabBarBadge: unreadCount }}
/>
<Tab.Screen
  name="VideoConferences"
  component={VideoStack}
/>
```

Créer Stack Navigators:
```typescript
const MessagesStack = () => (
  <Stack.Navigator>
    <Stack.Screen name="MessagesList" component={MessagesListScreen} />
    <Stack.Screen name="Conversation" component={ConversationScreen} />
    <Stack.Screen name="NewMessage" component={NewMessageScreen} />
  </Stack.Navigator>
);

const VideoStack = () => (
  <Stack.Navigator>
    <Stack.Screen name="VideoList" component={VideoConferencesListScreen} />
    <Stack.Screen name="VideoRoom" component={VideoRoomScreen} />
  </Stack.Navigator>
);
```

---

## 📦 Dépendances à Installer

```bash
# Image picker pour photo profil
npx expo install expo-image-picker

# File system pour gestion fichiers
npx expo install expo-file-system

# WebRTC pour vidéo (si besoin)
npm install react-native-webrtc

# Ou Daily.co pour vidéo (plus simple)
npm install @daily-co/react-native-daily-js

# Push notifications (si pas déjà fait)
npx expo install expo-notifications
```

---

## 🎯 Plan d'Exécution Recommandé

### Phase 1: Backend Core (2-3h)
1. ✅ Corriger ProfileController (FAIT)
2. ✅ Créer October2025TimeSlotsSeeder (FAIT)
3. ⏳ Implémenter MessageController mobile
4. ⏳ Implémenter VideoConferenceController mobile
5. ⏳ Implémenter FamilyMemberController mobile
6. ⏳ Ajouter photo upload dans ProfileController
7. ⏳ Ajouter email cancellation

### Phase 2: Frontend Messaging (3-4h)
1. Créer messageService.ts
2. Créer MessagesListScreen
3. Créer ConversationScreen
4. Créer composants réutilisables
5. Tester flow complet

### Phase 3: Frontend Video Conférence (4-5h)
1. Choisir solution WebRTC (Daily.co recommandé)
2. Créer videoConferenceService.ts
3. Créer VideoConferencesListScreen
4. Créer VideoRoomScreen
5. Gérer permissions caméra/micro
6. Tester flow complet

### Phase 4: Famille & Photo (2-3h)
1. Créer familyService.ts
2. Créer écrans gestion famille
3. Implémenter photo picker
4. Créer ChangePhotoScreen
5. Tester uploads

### Phase 5: Polish & Tests (2h)
1. Ajouter loading states
2. Gérer erreurs network
3. Ajouter retry logic
4. Tester tous les flows
5. Documenter API

**Total estimé:** 13-17 heures

---

## 🔐 Sécurité & Permissions

### Backend (Laravel Policies)
Créer policies si manquantes:

```php
app/Policies/
├── MessagePolicy.php         // Vérifier sender/recipient
├── VideoConferencePolicy.php // Vérifier participant
└── FamilyMemberPolicy.php    // Vérifier ownership
```

### Frontend (Permissions React Native)
Demander permissions avant accès:

```typescript
// Caméra/Micro pour vidéo
import { Camera } from 'expo-camera';
const { status } = await Camera.requestCameraPermissionsAsync();

// Photos pour upload
import * as ImagePicker from 'expo-image-picker';
const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();
```

---

## 📊 Métriques de Succès

### Fonctionnalités Implémentées
- [ ] Messaging patient-docteur
- [ ] Vidéo conférence
- [ ] Gestion membres famille
- [ ] Upload photo profil
- [ ] Email annulation RDV

### Qualité Code
- [ ] Tests unitaires controllers
- [ ] Tests intégration API
- [ ] Documentation JSDoc
- [ ] TypeScript strict mode
- [ ] Error handling complet

### User Experience
- [ ] Loading states
- [ ] Error messages clairs
- [ ] Offline support (cache)
- [ ] Animations fluides
- [ ] Accessibilité (a11y)

---

## 📚 Ressources

### Documentation Laravel
- [File Storage](https://laravel.com/docs/12.x/filesystem)
- [Mail](https://laravel.com/docs/12.x/mail)
- [Broadcasting](https://laravel.com/docs/12.x/broadcasting)

### Documentation React Native
- [Expo Image Picker](https://docs.expo.dev/versions/latest/sdk/imagepicker/)
- [React Navigation](https://reactnavigation.org/docs/getting-started)
- [React Query](https://tanstack.com/query/latest/docs/framework/react/overview)

### Documentation WebRTC
- [Daily.co React Native](https://docs.daily.co/guides/products/mobile/react-native)
- [react-native-webrtc](https://github.com/react-native-webrtc/react-native-webrtc)

---

**Prochaine Étape:** Implémenter les controllers backend (Phase 1)
