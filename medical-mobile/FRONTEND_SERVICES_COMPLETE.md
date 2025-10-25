# Frontend Services Implementation Complete - 25 Octobre 2025

## ✅ Phase 1 Terminée: Services TypeScript

### Fichiers Créés/Modifiés

**1. Types API Étendus** ✅
**Fichier:** `src/types/api.types.ts`
**Ajouts:**
- `Message` interface (17 champs)
- `Conversation` interface
- `SendMessageData` interface
- `FamilyMember` interface (15 champs)
- `FamilyMemberData` interface (10 champs)

**2. Message Service** ✅
**Fichier:** `src/services/messageService.ts` (77 lignes)
**Méthodes:**
```typescript
messageService.getConversations()           // Liste toutes les conversations
messageService.getConversation(userId)      // Messages avec un utilisateur
messageService.sendMessage(data)            // Envoyer message
messageService.getDoctors()                 // Liste médecins disponibles
messageService.markAsRead(messageId)        // Marquer comme lu
messageService.getUnreadCount()             // Compteur messages non lus
```

**3. Family Service** ✅
**Fichier:** `src/services/familyService.ts` (57 lignes)
**Méthodes:**
```typescript
familyService.getFamilyMembers()            // Liste membres famille
familyService.getFamilyMember(id)           // Détails membre
familyService.addFamilyMember(data)         // Ajouter membre
familyService.updateFamilyMember(id, data)  // Modifier membre
familyService.deleteFamilyMember(id)        // Supprimer membre
```

**4. Profile Service Étendu** ✅
**Fichier:** `src/services/profileService.ts`
**Nouvelles méthodes:**
```typescript
profileService.uploadPhoto(photoUri)        // Upload photo profil
profileService.deletePhoto()                // Supprimer photo
```

---

## 🧪 Comment Tester les Services

### 1. Test Message Service

Créer un fichier de test temporaire:

```typescript
// Test dans ProfileScreen ou créer TestScreen.tsx

import { messageService } from '../services/messageService';
import { useQuery } from '@tanstack/react-query';

// Dans votre composant:
const { data: conversations } = useQuery({
  queryKey: ['conversations'],
  queryFn: () => messageService.getConversations(),
});

console.log('Conversations:', conversations);

// Test doctors list
const { data: doctors } = useQuery({
  queryKey: ['doctors'],
  queryFn: () => messageService.getDoctors(),
});

console.log('Doctors:', doctors);

// Test unread count
const { data: unread } = useQuery({
  queryKey: ['unread'],
  queryFn: () => messageService.getUnreadCount(),
});

console.log('Unread count:', unread);
```

### 2. Test Family Service

```typescript
import { familyService } from '../services/familyService';

// Get family members
const { data: members } = useQuery({
  queryKey: ['family'],
  queryFn: () => familyService.getFamilyMembers(),
});

console.log('Family members:', members);

// Add family member
const addMutation = useMutation({
  mutationFn: familyService.addFamilyMember,
  onSuccess: (data) => {
    console.log('Member added:', data);
  },
});

// Test add
addMutation.mutate({
  first_name: 'Marie',
  last_name: 'Dupont',
  relationship: 'Fille',
  date_of_birth: '2015-05-10',
  gender: 'female',
});
```

### 3. Test Profile Photo

```typescript
import * as ImagePicker from 'expo-image-picker';
import { profileService } from '../services/profileService';

// Request permission
const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();

if (status === 'granted') {
  // Pick image
  const result = await ImagePicker.launchImageLibraryAsync({
    mediaTypes: ImagePicker.MediaTypeOptions.Images,
    allowsEditing: true,
    aspect: [1, 1],
    quality: 0.8,
  });

  if (!result.canceled) {
    // Upload
    const uploadResult = await profileService.uploadPhoto(result.assets[0].uri);
    console.log('Photo uploaded:', uploadResult);
  }
}
```

---

## 📋 Prochaines Étapes: Phase 2 - Screens

### Écrans à Créer (Ordre Recommandé)

#### 1. Profile avec Photo (30min - PRIORITÉ HAUTE)
**Fichier:** Modifier `src/screens/profile/ProfileScreen.tsx`
**Ajouter:**
- Affichage photo profil actuelle
- Bouton "Changer photo"
- Bouton "Supprimer photo"

**Code exemple:**
```typescript
import * as ImagePicker from 'expo-image-picker';

const handleChangePhoto = async () => {
  const result = await ImagePicker.launchImageLibraryAsync({
    mediaTypes: ImagePicker.MediaTypeOptions.Images,
    allowsEditing: true,
    aspect: [1, 1],
    quality: 0.8,
  });

  if (!result.canceled) {
    // Upload
    uploadPhotoMutation.mutate(result.assets[0].uri);
  }
};
```

#### 2. Messages List Screen (1h)
**Fichier:** `src/screens/messages/MessagesListScreen.tsx`
**Fonctionnalités:**
- Liste conversations
- Badge unread count
- Recherche conversations
- Navigation vers ConversationScreen

#### 3. Conversation Screen (1.5h)
**Fichier:** `src/screens/messages/ConversationScreen.tsx`
**Fonctionnalités:**
- Chat interface
- Bulles messages sent/received
- Input message
- Auto-scroll
- Mark as read automatique

#### 4. Family Members List (1h)
**Fichier:** `src/screens/family/FamilyMembersListScreen.tsx`
**Fonctionnalités:**
- Liste membres famille
- Card avec photo, nom, âge, relation
- Actions: Modifier, Supprimer
- Bouton "Ajouter membre"

#### 5. Add/Edit Family Member (1h)
**Fichiers:**
- `src/screens/family/AddFamilyMemberScreen.tsx`
- `src/screens/family/EditFamilyMemberScreen.tsx`
**Fonctionnalités:**
- Formulaire complet
- Validation
- Date picker
- Gender picker

---

## 🎨 Composants Réutilisables à Créer

### 1. MessageBubble.tsx
```typescript
interface MessageBubbleProps {
  message: string;
  isSent: boolean;
  timestamp: string;
  isRead?: boolean;
}
```

### 2. FamilyMemberCard.tsx
```typescript
interface FamilyMemberCardProps {
  member: FamilyMember;
  onEdit: () => void;
  onDelete: () => void;
}
```

### 3. ProfileAvatar.tsx
```typescript
interface ProfileAvatarProps {
  photoUrl?: string;
  name: string;
  size?: 'small' | 'medium' | 'large';
  editable?: boolean;
  onPress?: () => void;
}
```

---

## 🔧 Installation Dépendances Manquantes

```bash
# Image picker pour photo profil
cd medical-mobile
npx expo install expo-image-picker

# File system
npx expo install expo-file-system

# Permissions
npx expo install expo-permissions
```

---

## 📊 Progression

### Phase 1: Services TypeScript ✅ (100%)
- ✅ api.types.ts étendu
- ✅ messageService.ts créé
- ✅ familyService.ts créé
- ✅ profileService.ts étendu

### Phase 2: Screens React Native ⏳ (0%)
- ⏳ Profile avec photo (30min)
- ⏳ Messages screens (2.5h)
- ⏳ Family screens (2h)
- ⏳ Navigation updates (30min)

**Total Phase 2:** 5-6 heures

---

## 💡 Quick Start pour Tester

### Option 1: Test Rapide dans ProfileScreen

Modifier `src/screens/profile/ProfileScreen.tsx`:

```typescript
import { messageService } from '../../services/messageService';
import { familyService } from '../../services/familyService';
import { useQuery } from '@tanstack/react-query';

// Ajouter dans le composant:
const { data: unreadCount } = useQuery({
  queryKey: ['unread-messages'],
  queryFn: async () => {
    const response = await messageService.getUnreadCount();
    return response.data?.count || 0;
  },
});

const { data: familyMembers } = useQuery({
  queryKey: ['family-members'],
  queryFn: async () => {
    const response = await familyService.getFamilyMembers();
    return response.data || [];
  },
});

// Afficher dans l'UI:
<Text>Messages non lus: {unreadCount}</Text>
<Text>Membres famille: {familyMembers?.length || 0}</Text>
```

### Option 2: Vérifier avec cURL

```bash
# Get token
TOKEN="votre_token_sanctum"

# Test messages
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/mobile/v1/messages

# Test family members
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/mobile/v1/family-members

# Test doctors list
curl -H "Authorization: Bearer $TOKEN" \
  http://localhost:8000/api/mobile/v1/messages/doctors
```

---

## 🐛 Troubleshooting

### Erreur: "Failed to fetch"
**Solution:** Vérifier que Laravel serve tourne
```bash
cd /home/masin/phpStormProjects/online-booking-system
php artisan serve
```

### Erreur: "Unauthenticated"
**Solution:** Vérifier token Sanctum valide
```typescript
import { useAuthStore } from '../store/authStore';
const { token } = useAuthStore();
console.log('Token:', token); // Doit être présent
```

### Erreur: FormData photo upload
**Solution:** Vérifier permissions
```typescript
import * as ImagePicker from 'expo-image-picker';

const { status } = await ImagePicker.requestMediaLibraryPermissionsAsync();
if (status !== 'granted') {
  alert('Permission requise');
}
```

---

## 📚 Documentation API

### Messages Endpoints
```
GET    /api/mobile/v1/messages                       # Conversations
GET    /api/mobile/v1/messages/conversation/{userId} # Chat
POST   /api/mobile/v1/messages                       # Send
GET    /api/mobile/v1/messages/doctors               # Doctors list
POST   /api/mobile/v1/messages/{id}/read             # Mark read
GET    /api/mobile/v1/messages/unread-count          # Count
```

### Family Members Endpoints
```
GET    /api/mobile/v1/family-members                 # List
POST   /api/mobile/v1/family-members                 # Create
GET    /api/mobile/v1/family-members/{id}            # Show
PUT    /api/mobile/v1/family-members/{id}            # Update
DELETE /api/mobile/v1/family-members/{id}            # Delete
```

### Profile Photo Endpoints
```
POST   /api/mobile/v1/profile/photo                  # Upload
DELETE /api/mobile/v1/profile/photo                  # Delete
```

---

## ✅ Checklist Implementation

### Services ✅
- [x] Types API étendus
- [x] messageService.ts
- [x] familyService.ts
- [x] profileService.ts photo upload

### Screens à Faire ⏳
- [ ] Profile photo UI (30min)
- [ ] MessagesListScreen (1h)
- [ ] ConversationScreen (1.5h)
- [ ] FamilyMembersListScreen (1h)
- [ ] AddFamilyMemberScreen (1h)
- [ ] EditFamilyMemberScreen (30min)

### Navigation ⏳
- [ ] Ajouter onglet Messages
- [ ] Ajouter stack Family
- [ ] Badge unread messages

**Temps restant estimé:** 5-6 heures

---

**Date:** 25 Octobre 2025
**Status:** Phase 1 complète (Services), Phase 2 à faire (Screens)
**Prochaine étape:** Installer expo-image-picker et commencer ProfileScreen photo
