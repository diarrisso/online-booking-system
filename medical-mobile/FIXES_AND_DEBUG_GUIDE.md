# Guide des Corrections et Débogage - 25 Octobre 2025

## 🔧 Problèmes Corrigés

### 1. ✅ Photo de Profil (profile_photo_path manquant)

**Problème:** La colonne `profile_photo_path` n'existait pas dans la table `patients`.

**Correction:**
```bash
# Migration créée et exécutée
php artisan make:migration add_profile_photo_to_patients_table
php artisan migrate
```

**Fichiers modifiés:**
- `database/migrations/2025_10_25_101850_add_profile_photo_to_patients_table.php` - Ajout colonne
- `app/Models/Patient.php` - Ajout à $fillable + accessor `profile_photo_url`

**Code ajouté au modèle Patient:**
```php
protected $fillable = [
    // ... existing fields
    'profile_photo_path',
];

public function getProfilePhotoUrlAttribute(): ?string
{
    return $this->profile_photo_path
        ? \Storage::url($this->profile_photo_path)
        : null;
}
```

### 2. ✅ NewMessageScreen Créé

**Problème:** Le screen pour composer un nouveau message n'existait pas.

**Correction:**
- Créé `src/screens/messages/NewMessageScreen.tsx` (300+ lignes)
- Ajouté à la navigation dans `AppNavigator.tsx`

**Fonctionnalités:**
- Liste des docteurs disponibles
- Sélection radio button
- Champ sujet (optionnel)
- Champ message (requis, max 1000 chars)
- Validation + envoi

### 3. ⏳ VideoConferenceController (À Implémenter)

**Status:** Pas encore implémenté pour mobile

**TODO:** Créer `app/Http/Controllers/Api/Mobile/VideoConferenceController.php`

---

## 🧪 Comment Tester les Fonctionnalités

### Test 1: Photo de Profil

**Backend:**
```bash
# 1. Vérifier que la migration a réussi
php artisan migrate:status

# 2. Tester avec curl (nécessite token)
TOKEN="votre_token_sanctum"

# Upload photo
curl -X POST http://localhost:8000/api/mobile/v1/profile/photo \
  -H "Authorization: Bearer $TOKEN" \
  -F "photo=@/path/to/image.jpg"

# Get profile (doit contenir profile_photo_url)
curl http://localhost:8000/api/mobile/v1/profile \
  -H "Authorization: Bearer $TOKEN"
```

**Frontend (App):**
1. Ouvrir app → Onglet "Profil"
2. Cliquer sur l'avatar
3. Sélectionner une image
4. Vérifier l'upload
5. Vérifier l'affichage
6. Tester "Supprimer"

### Test 2: Messages (CRUD Complet)

**Backend:**
```bash
TOKEN="votre_token_sanctum"

# 1. Liste docteurs disponibles
curl http://localhost:8000/api/mobile/v1/messages/doctors \
  -H "Authorization: Bearer $TOKEN"

# 2. Envoyer un message
curl -X POST http://localhost:8000/api/mobile/v1/messages \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "recipient_id": 1,
    "subject": "Test sujet",
    "message": "Test message contenu"
  }'

# 3. Lister conversations
curl http://localhost:8000/api/mobile/v1/messages \
  -H "Authorization: Bearer $TOKEN"

# 4. Voir conversation spécifique
curl http://localhost:8000/api/mobile/v1/messages/conversation/1 \
  -H "Authorization: Bearer $TOKEN"

# 5. Marquer comme lu
curl -X POST http://localhost:8000/api/mobile/v1/messages/1/read \
  -H "Authorization: Bearer $TOKEN"

# 6. Compter non lus
curl http://localhost:8000/api/mobile/v1/messages/unread-count \
  -H "Authorization: Bearer $TOKEN"
```

**Frontend (App):**
1. Onglet "Messages"
2. Cliquer FAB "+"
3. Sélectionner docteur
4. Taper message
5. Envoyer
6. Vérifier dans liste conversations
7. Ouvrir conversation
8. Tester réponse
9. Vérifier mark as read
10. Vérifier unread badge

### Test 3: Famille (CRUD Complet)

**Backend:**
```bash
TOKEN="votre_token_sanctum"

# 1. Créer membre famille
curl -X POST http://localhost:8000/api/mobile/v1/family-members \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Marie",
    "last_name": "Dupont",
    "relationship": "Fille",
    "date_of_birth": "2015-05-20",
    "gender": "female",
    "phone": "+33 6 12 34 56 78",
    "blood_type": "A+",
    "allergies": "Arachides"
  }'

# 2. Lister membres
curl http://localhost:8000/api/mobile/v1/family-members \
  -H "Authorization: Bearer $TOKEN"

# 3. Voir un membre
curl http://localhost:8000/api/mobile/v1/family-members/1 \
  -H "Authorization: Bearer $TOKEN"

# 4. Modifier membre
curl -X PUT http://localhost:8000/api/mobile/v1/family-members/1 \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "phone": "+33 6 99 88 77 66"
  }'

# 5. Supprimer membre
curl -X DELETE http://localhost:8000/api/mobile/v1/family-members/1 \
  -H "Authorization: Bearer $TOKEN"
```

**Frontend (App):**
1. Onglet "Famille"
2. Cliquer FAB "+" ou "Ajouter un membre"
3. Remplir formulaire
4. Soumettre
5. Vérifier dans liste
6. Cliquer ✏️ (Edit)
7. Modifier champs
8. Enregistrer
9. Vérifier modifications
10. Cliquer 🗑️ (Delete)
11. Confirmer suppression

---

## 🐛 Débogage Problèmes Communs

### Problème: "Creation ne marche pas"

**Diagnostic:**
```bash
# 1. Vérifier logs Laravel
tail -f storage/logs/laravel.log

# 2. Tester API directement avec curl
# (voir exemples ci-dessus)

# 3. Vérifier console browser/React Native Debugger
# Rechercher erreurs réseau ou validation
```

**Erreurs possibles:**

**A. Erreur 422 (Validation Failed)**
```json
{
  "success": false,
  "errors": {
    "date_of_birth": ["Format de date invalide"]
  }
}
```
**Solution:** Vérifier format date (YYYY-MM-DD)

**B. Erreur 401 (Unauthenticated)**
```json
{
  "message": "Unauthenticated."
}
```
**Solution:** Token Sanctum expiré ou invalide. Se reconnecter.

**C. Erreur 500 (Server Error)**
```bash
# Vérifier logs
tail -f storage/logs/laravel.log
```
**Solutions possibles:**
- Migration pas exécutée
- Colonne manquante dans table
- Relation Eloquent incorrecte

### Problème: CRUD Messages ne marche pas

**Checklist:**
1. ✅ Backend Laravel tourne? → `php artisan serve`
2. ✅ API accessible? → `curl http://localhost:8000/api/mobile/v1/messages/doctors`
3. ✅ Token valide? → Vérifier dans AsyncStorage
4. ✅ User a role "Patient"? → Vérifier dans DB
5. ✅ Docteurs existent? → `SELECT * FROM doctors LIMIT 5;`

**Test Backend Isolé:**
```bash
# Get list of doctors
curl -v http://localhost:8000/api/mobile/v1/messages/doctors \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"

# Si erreur 404 → Route pas définie
# Si erreur 500 → Check logs Laravel
# Si erreur 401 → Token invalide
```

**Test Frontend Isolé:**
```typescript
// Dans MessagesListScreen, ajouter console.log
const { data, error } = useQuery({
  queryKey: [QUERY_KEYS.MESSAGES],
  queryFn: messageService.getConversations,
  onSuccess: (data) => {
    console.log('✅ Messages loaded:', data);
  },
  onError: (error) => {
    console.error('❌ Messages error:', error);
  },
});
```

### Problème: CRUD Famille ne marche pas

**Diagnostic étape par étape:**

**1. Tester création backend directement:**
```bash
curl -X POST http://localhost:8000/api/mobile/v1/family-members \
  -H "Authorization: Bearer $TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "first_name": "Test",
    "last_name": "User",
    "relationship": "Fils",
    "date_of_birth": "2010-01-15"
  }' \
  -v
```

**Si succès:** Problème est côté frontend
**Si échec:** Problème est côté backend

**2. Vérifier table `family_members` existe:**
```bash
php artisan tinker
>>> \Schema::hasTable('family_members')
=> true

>>> \DB::table('family_members')->count()
=> 0  # ou nombre de membres existants
```

**3. Vérifier relation Patient → FamilyMember:**
```bash
php artisan tinker
>>> $patient = \App\Models\Patient::first()
>>> $patient->familyMembers
=> Illuminate\Database\Eloquent\Collection {#...}
```

**4. Test frontend avec logs:**
```typescript
// Dans AddFamilyMemberScreen
const addMutation = useMutation({
  mutationFn: familyService.addFamilyMember,
  onSuccess: (data) => {
    console.log('✅ Member added:', data);
  },
  onError: (error) => {
    console.error('❌ Add error:', error);
    console.error('Response:', error.response?.data);
  },
});
```

---

## 📱 Vérifier l'État de l'App

### 1. Vérifier Token Sanctum

```typescript
// Dans n'importe quel screen
import { useAuthStore } from '../store/authStore';

const { token, user } = useAuthStore();
console.log('Token:', token);
console.log('User:', user);
```

**Token doit ressembler à:**
```
1|randomstring1234567890abcdef...
```

### 2. Vérifier API Base URL

```typescript
// Dans src/constants/config.ts
console.log('API_BASE_URL:', API_BASE_URL);
```

**Doit afficher:**
```
http://localhost:8000/api/mobile/v1
```

**⚠️ IMPORTANT:**
- Sur émulateur Android: Utiliser `http://10.0.2.2:8000`
- Sur téléphone physique: Utiliser IP de votre machine (ex: `http://192.168.1.100:8000`)

### 3. Vérifier React Query Cache

```typescript
// Dans n'importe quel screen
import { useQueryClient } from '@tanstack/react-query';

const queryClient = useQueryClient();
console.log('Cache:', queryClient.getQueryData([QUERY_KEYS.MESSAGES]));
```

---

## 🔍 Logs Utiles

### Backend (Laravel)

```bash
# Terminal 1: Laravel logs en temps réel
tail -f storage/logs/laravel.log

# Terminal 2: Query logs (si activé)
tail -f storage/logs/query.log

# Voir dernières erreurs
tail -n 50 storage/logs/laravel.log | grep ERROR
```

### Frontend (React Native)

```bash
# Terminal Expo: Tous les logs
npx expo start

# React Native Debugger:
# 1. Installer: https://github.com/jhen0409/react-native-debugger
# 2. Ouvrir app → Shake device → "Debug"
# 3. Voir Console/Network tabs
```

### Chrome DevTools (Web)

```bash
# 1. Lancer web version
npx expo start --web

# 2. Ouvrir dans Chrome
# 3. F12 → Console
# 4. Network tab pour voir requests
```

---

## ✅ Checklist Complète de Débogage

### Avant de Tester

- [ ] Laravel serve tourne (`php artisan serve`)
- [ ] Expo tourne (`npx expo start`)
- [ ] DB migrée (`php artisan migrate:status`)
- [ ] User test existe avec rôle Patient
- [ ] Docteurs existent dans DB

### Test Création Membre Famille

- [ ] Token valide récupéré
- [ ] Formulaire rempli correctement
- [ ] Date au format YYYY-MM-DD
- [ ] Backend répond 201 Created
- [ ] Membre apparaît dans liste
- [ ] Rechargement (pull-to-refresh) fonctionne

### Test Messages

- [ ] Au moins 1 docteur existe
- [ ] Peut voir liste docteurs
- [ ] Peut envoyer message
- [ ] Message apparaît dans conversation
- [ ] Polling fonctionne (5 sec)
- [ ] Mark as read fonctionne
- [ ] Unread count mis à jour

### Test Photo Profil

- [ ] Permission galerie accordée
- [ ] Image sélectionnée
- [ ] Upload réussit (201)
- [ ] Photo affichée immédiatement
- [ ] URL complète (`/storage/profile-photos/...`)
- [ ] Delete fonctionne

---

## 🚀 Next Steps (Fonctionnalités Manquantes)

### 1. Video Conference

**Backend:**
```php
// Créer app/Http/Controllers/Api/Mobile/VideoConferenceController.php
public function create(Request $request) {
    // Créer room video conference
}

public function join($roomId) {
    // Rejoindre room existante
}
```

**Frontend:**
```typescript
// Créer src/screens/video/VideoConferenceScreen.tsx
// Utiliser library: react-native-webrtc ou @daily-co/react-native-daily-js
```

### 2. Appointment Cancellation

**Backend:**
```php
// Dans AppointmentController
public function cancel(Request $request, $id) {
    $appointment = Appointment::findOrFail($id);
    $appointment->update(['status' => 'cancelled']);

    // Send email
    Mail::to($appointment->patient->user->email)
        ->send(new AppointmentCancelled($appointment));

    return response()->json(['success' => true]);
}
```

### 3. Book for Family Member

**Frontend:**
```typescript
// Dans BookAppointmentScreen, ajouter:
const [selectedMemberId, setSelectedMemberId] = useState<number | null>(null);

// API call:
await appointmentService.bookAppointment({
  ...data,
  family_member_id: selectedMemberId,  // NEW
});
```

---

## 📞 Support

Si problème persiste après avoir suivi ce guide:

1. ✅ Vérifier logs Laravel (`storage/logs/laravel.log`)
2. ✅ Vérifier console React Native
3. ✅ Tester API avec curl
4. ✅ Vérifier migrations exécutées
5. ✅ Vérifier seeders exécutés

**Commande magique de reset:**
```bash
# ⚠️ ATTENTION: Efface toutes les données
php artisan migrate:fresh --seed
```

---

## ✅ Vidéoconférence (25 Octobre 2025 - COMPLÉTÉ)

**Backend API:**
- ✅ VideoConferenceController créé (`app/Http/Controllers/Api/Mobile/VideoConferenceController.php`)
- ✅ Routes ajoutées (`routes/mobile.php`)
- ✅ 4 endpoints disponibles

**Frontend Mobile:**
- ✅ Service créé (`src/services/videoConferenceService.ts`)
- ✅ VideoConferencesListScreen - Liste des conférences
- ✅ VideoConferenceDetailScreen - Détails + Bouton rejoindre
- ✅ VideoConferenceRoomScreen - WebView Jitsi Meet
- ✅ Navigation configurée avec onglet 📹 Vidéos

**Endpoints API:**
```
GET  /api/mobile/v1/video-conferences          - Liste toutes les conférences
GET  /api/mobile/v1/video-conferences/upcoming - 5 prochaines
GET  /api/mobile/v1/video-conferences/{id}     - Détails
POST /api/mobile/v1/video-conferences/{id}/join - Rejoindre
```

**Test Backend:**
```bash
TOKEN="votre_token"

# Liste conférences
curl http://localhost:8000/api/mobile/v1/video-conferences \
  -H "Authorization: Bearer $TOKEN"

# Rejoindre conférence
curl -X POST http://localhost:8000/api/mobile/v1/video-conferences/1/join \
  -H "Authorization: Bearer $TOKEN"
```

**Test Frontend:**
1. Aller sur l'onglet "Vidéos" 📹
2. Liste des vidéoconférences s'affiche
3. Cliquer sur une conférence
4. Voir détails + statut (planifiée/active/terminée)
5. Cliquer "Rejoindre" (10 min avant l'heure possible)
6. WebView Jitsi s'ouvre
7. Participer à la vidéoconférence
8. Bouton "Quitter" en bas pour sortir

---

## 🔌 Accès Mobile au QR Code (25 Octobre 2025 - RÉSOLU)

### Problème
Tu ne peux pas accéder au QR code depuis ton téléphone à cause de DNS/réseau.

### Solution

**1. IP de ta machine WSL2:** `172.24.56.219`
**2. Laravel tourne sur:** `http://0.0.0.0:8002`

**Pour accéder depuis ton téléphone:**

```
http://172.24.56.219:8002/admin/patient-registration-qr
```

**Checklist pour accès mobile:**

✅ **Étape 1:** Assure-toi que ton téléphone et ton PC sont sur le **même réseau WiFi**

✅ **Étape 2:** Ouvre ton navigateur mobile (Chrome/Safari)

✅ **Étape 3:** Va sur: `http://172.24.56.219:8002`

✅ **Étape 4:** Connecte-toi avec: `admin@cabinet.com` / `Admin@123`

✅ **Étape 5:** Clique sur "QR Code Inscription" dans le menu Medical

**Si ça ne marche toujours pas:**

```bash
# Vérifier que le serveur écoute bien sur 0.0.0.0
tail -f /tmp/laravel-lan.log

# Devrait afficher:
# INFO  Server running on [http://0.0.0.0:8002]

# Tester depuis le PC d'abord
curl http://172.24.56.219:8002

# Si erreur 403/404 → Vérifier firewall WSL2
# Sur Windows PowerShell (Admin):
New-NetFirewallRule -DisplayName "WSL Laravel" -Direction Inbound -LocalPort 8002 -Protocol TCP -Action Allow
```

**Pour l'app mobile React Native:**

Modifie `/medical-mobile/src/constants/config.ts`:

```typescript
export const API_BASE_URL = __DEV__
  ? 'http://172.24.56.219:8002/api/mobile/v1'  // ✅ IP locale pour téléphone
  : 'https://your-production-url.com/api/mobile/v1';
```

**URLs complètes à utiliser depuis mobile:**

- **QR Code Admin:** `http://172.24.56.219:8002/admin/patient-registration-qr`
- **API Mobile:** `http://172.24.56.219:8002/api/mobile/v1`
- **Backend Web:** `http://172.24.56.219:8002`

---

**Date:** 25 Octobre 2025
**Status:** Profile photo ✅ | NewMessage ✅ | VideoConf ✅ | QR Code ✅ | Accès Mobile ✅ | Debug guide ✅
