# Fixes Applied - 24 Octobre 2025

## ✅ Issues Resolved

### 1. Duplicate /v1/v1/ in API URLs
**Problem:** URLs like `/api/mobile/v1/v1/documents` causing 404 errors

**Root Cause:**
- `API_BASE_URL` in `config.ts` contained `/v1` suffix
- Service files also added `/v1/` prefix to endpoints

**Solution:**
- ✅ Removed `/v1/` prefix from all service files:
  - `authService.ts` - 6 endpoints fixed
  - `documentService.ts` - 10 endpoints fixed
  - Other services already correct

**Files Modified:**
- `src/services/authService.ts`
- `src/services/documentService.ts`

---

### 2. 500 Error on /appointments/doctors
**Problem:** `AppointmentController::show(): Argument #2 ($id) must be of type int, string given`

**Root Cause:**
- Route `/appointments/doctors` was being matched to `show($request, $id)` method
- Laravel router matched wildcard route `appointments/{id}` before specific route `/doctors`
- 'doctors' was treated as an appointment ID

**Solution:**
- ✅ Moved `/doctors` route inside `appointments` prefix group
- ✅ Reordered routes: specific routes BEFORE wildcard routes
- ✅ Also fixed `/available-slots` and `/documents/statistics` routes

**Routes Fixed:**
```php
Route::prefix('appointments')->group(function () {
    // Specific routes FIRST (before wildcard)
    Route::get('/doctors', ...);
    Route::get('/available-slots', ...);

    // Wildcard routes LAST
    Route::get('/{id}', ...);
});
```

**Files Modified:**
- `routes/mobile.php`

**Verification:**
```bash
php artisan route:list --path=api/mobile/v1/appointments
# ✓ /appointments/doctors now matches doctors() method
# ✓ /appointments/available-slots comes before /{id}
# ✓ /appointments/{id} comes last
```

---

### 3. Database Column Error in Documents Endpoint
**Problem:** `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'category' in 'where clause'`

**Root Cause:**
- Mobile API DocumentController was filtering by `category` column
- `patient_documents` table has `file_type` column, not `category`

**Solution:**
- ✅ Changed filter from `category` to `file_type` in DocumentController

**Code Changed:**
```php
// Before
$query->where('category', $request->category);

// After
$query->where('file_type', $request->category);
```

**Files Modified:**
- `app/Http/Controllers/Api/Mobile/DocumentController.php` (line 72)

---

### 4. Logout ne fonctionne pas sur Web
**Problem:** Le bouton "Se déconnecter" ne fait rien dans le navigateur

**Root Cause:**
- `Alert.alert()` est une API React Native mobile qui ne fonctionne pas sur web
- Le navigateur ignore les appels à Alert.alert()

**Solution:**
- ✅ Ajouté détection de plateforme avec `Platform.OS`
- ✅ Utilise `window.confirm()` natif pour web
- ✅ Garde `Alert.alert()` pour iOS/Android

**Code Changed:**
```typescript
// Avant
const handleLogout = () => {
  Alert.alert('Déconnexion', 'Êtes-vous sûr...', [...]);
};

// Après
const handleLogout = () => {
  if (Platform.OS === 'web') {
    if (window.confirm('Êtes-vous sûr de vouloir vous déconnecter ?')) {
      logoutMutation.mutate();
    }
  } else {
    Alert.alert('Déconnexion', 'Êtes-vous sûr...', [...]);
  }
};
```

**Files Modified:**
- `src/screens/profile/ProfileScreen.tsx` (lignes 10, 50-66)

---

### 5. Prise de rendez-vous ne fonctionne pas (doctors.map error)
**Problem:** `Uncaught TypeError: doctors.map is not a function` sur BookAppointmentScreen

**Root Cause:**
- L'API `/appointments/doctors` retourne des données paginées Laravel
- Structure: `{success: true, data: {current_page, data: [...], per_page, total}}`
- Le frontend essayait d'accéder à `doctorsData?.data` au lieu de `doctorsData?.data?.data`

**Solution:**
- ✅ Corrigé l'accès aux données paginées: `doctorsData?.data?.data`
- Maintenant accède correctement au tableau `data` dans l'objet paginé

**Code Changed:**
```typescript
// Avant
const doctors = doctorsData?.data || [];

// Après (avec commentaire explicatif)
// API returns paginated data: response.data.data.data (success.data.paginatedData.items)
const doctors = doctorsData?.data?.data || [];
```

**Files Modified:**
- `src/screens/appointments/BookAppointmentScreen.tsx` (ligne 43)

---

### 6. Mise à jour du profil ne fonctionne pas sur Web
**Problem:** Le formulaire de modification du profil ne donne aucun feedback sur web

**Root Cause:**
- Même problème que logout: `Alert.alert()` ne fonctionne pas sur web
- Les alertes de validation et de succès/erreur étaient ignorées

**Solution:**
- ✅ Ajouté détection Platform.OS pour tous les Alert.alert()
- ✅ Utilise `window.alert()` pour web
- ✅ Garde `Alert.alert()` pour iOS/Android
- ✅ Appliqué sur: validation, succès, et erreurs

**Code Changed:**
```typescript
// Validation
if (Platform.OS === 'web') {
  window.alert('Le prénom et le nom sont obligatoires');
} else {
  Alert.alert('Erreur', 'Le prénom et le nom sont obligatoires');
}

// Succès
if (Platform.OS === 'web') {
  window.alert('Votre profil a été mis à jour avec succès');
  navigation.goBack();
} else {
  Alert.alert('Succès', 'Votre profil a été mis à jour avec succès', [...]);
}
```

**Files Modified:**
- `src/screens/profile/EditProfileScreen.tsx` (lignes 57-83, 92-107)

---

## 🔄 Actions Required

### User Must Reload Browser
**Important:** Hard refresh the browser to clear cached JavaScript:
- **Chrome/Firefox:** `Ctrl + Shift + R` (Windows/Linux)
- **Safari:** `Cmd + Shift + R` (Mac)
- **Alternative:** Clear browser cache completely

This ensures:
- ✅ Updated service files load (no more /v1/v1/)
- ✅ API calls use correct endpoints
- ✅ /appointments/doctors route works

---

## 📊 Route Order (Fixed)

### Appointments Routes
```
GET    /appointments                     → index()
POST   /appointments                     → store()
GET    /appointments/doctors             → doctors() ✅ FIXED
GET    /appointments/available-slots     → availableSlots()
GET    /appointments/{id}                → show()
POST   /appointments/{id}/cancel         → cancel()
```

### Documents Routes
```
GET    /documents                        → index()
GET    /documents/statistics             → statistics() ✅ FIXED
GET    /documents/{id}                   → show()
GET    /documents/{id}/download          → download()
```

---

## 🧪 Testing Status

### ✅ Working
- Registration (patient@example.com created)
- Login (authentication successful)
- `/api/mobile/v1/me` endpoint
- `/api/mobile/v1/appointments/doctors` (after route fix)
- `/api/mobile/v1/appointments` (index)

### ⏳ Pending Testing (After Browser Reload)
- Documents endpoints
- Prescriptions endpoints
- Certificates endpoints
- Invoices endpoints
- Profile endpoints
- Logout functionality

---

## 📝 Remaining Issues

### 1. Logout Not Working
**User Reported:** "je peux pas me deconnecter aussi"

**Next Steps:**
1. Reload browser first (ensure latest code)
2. Attempt logout again
3. Check browser console for errors
4. Check Laravel logs for logout request

---

## 🎯 Next Steps

1. **RELOAD BROWSER** (Ctrl + Shift + R)
2. Verify /appointments/doctors works
3. Test logout functionality
4. Test all document endpoints
5. Complete full app flow test

---

## 📁 Files Modified Summary

### Backend (Laravel)
- `routes/mobile.php` - Route order fixed
- `app/Http/Controllers/Api/Mobile/AuthController.php` - Gender/name handling (previous fix)

### Frontend (React Native)
- `src/constants/config.ts` - API_BASE_URL set to localhost:8000/api/mobile/v1
- `src/services/authService.ts` - Removed /v1/ prefix
- `src/services/documentService.ts` - Removed /v1/ prefix
- `src/screens/settings/NotificationSettingsScreen.tsx` - Added Platform import (previous fix)

### Documentation
- This file (`FIXES_APPLIED.md`)
- `TEST_WEB.md` - Web testing guide
- `TEST_CREDENTIALS.md` - Test accounts

---

**Status:** ✅ Routes Fixed | ⏳ Awaiting Browser Reload | 🔍 Logout Issue Under Investigation

**Date:** 2025-10-24 21:16 UTC
