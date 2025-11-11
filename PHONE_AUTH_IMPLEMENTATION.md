# 📱 Authentification par Téléphone - Implémentation Complète

**Date:** 10 novembre 2025
**Version:** v1.0.0
**Statut:** ✅ **BACKEND IMPLÉMENTÉ** - Frontend en cours

---

## 📋 Vue d'ensemble

Le système dispose maintenant d'une **authentification par numéro de téléphone** avec vérification par SMS/OTP. Cette solution est **parfaite pour l'Afrique** (Guinée, Côte d'Ivoire, Sénégal, etc.) où beaucoup de personnes n'ont pas d'adresse email mais possèdent un téléphone mobile.

## ✨ Fonctionnalités Implémentées

### 1. Backend Laravel

#### ✅ Table `phone_verifications`

**Fichier:** `database/migrations/2025_11_10_000001_create_phone_verifications_table.php`

Structure:
```sql
- id
- phone_number (index) → Format: +224XXXXXXXXX
- code (6 digits) → Code OTP
- purpose (enum: login, register, reset_password)
- verified (boolean)
- expires_at (timestamp) → Expire après 5 minutes
- ip_address
- user_agent
- attempts (max 5)
- timestamps
```

#### ✅ Modèle `PhoneVerification`

**Fichier:** `app/Models/PhoneVerification.php`

**Méthodes principales:**
- `generateCode()` - Génère un code à 6 chiffres
- `createOrUpdate()` - Crée ou met à jour un code OTP
- `isValid()` - Vérifie si le code est encore valide
- `verify()` - Vérifie le code saisi
- `cleanupExpired()` - Nettoie les anciens codes (à programmer dans le Scheduler)

**Scopes:**
- `valid()` - Codes non expirés et non vérifiés
- `forPhone()` - Codes pour un numéro spécifique
- `forPurpose()` - Codes par objectif (login, register)

#### ✅ Service SMS Amélioré

**Fichier:** `app/Services/SmsService.php`

**Nouvelles méthodes:**
```php
// Envoyer un code OTP
sendOtp(string $phoneNumber, string $code)

// Valider format téléphone
validatePhoneNumber(string $phoneNumber): bool

// Formater numéro en format international
formatPhoneNumber(string $phoneNumber, string $countryCode = '224'): string

// Liste des pays supportés
getSupportedCountries(): array
```

**Pays supportés (18 pays):**

**Afrique de l'Ouest:**
- 🇬🇳 Guinée (+224)
- 🇨🇮 Côte d'Ivoire (+225)
- 🇸🇳 Sénégal (+221)
- 🇲🇱 Mali (+223)
- 🇧🇫 Burkina Faso (+226)
- 🇳🇪 Niger (+227)
- 🇹🇬 Togo (+228)
- 🇧🇯 Bénin (+229)

**Afrique Centrale:**
- 🇨🇲 Cameroun (+237)
- 🇬🇦 Gabon (+241)
- 🇨🇬 Congo (+242)
- 🇨🇩 RD Congo (+243)

**Maghreb:**
- 🇲🇦 Maroc (+212)
- 🇩🇿 Algérie (+213)
- 🇹🇳 Tunisie (+216)

**Europe:**
- 🇫🇷 France (+33)
- 🇩🇪 Allemagne (+49)
- 🇧🇪 Belgique (+32)
- 🇨🇭 Suisse (+41)

#### ✅ Contrôleur `PhoneAuthController`

**Fichier:** `app/Http/Controllers/Auth/PhoneAuthController.php`

**Endpoints implémentés:**

1. **POST `/phone/send-code`** - Envoyer code OTP
   ```json
   {
     "phone_number": "621234567",
     "country_code": "+224",
     "purpose": "login" // ou "register"
   }
   ```

2. **POST `/phone/verify-code`** - Vérifier code OTP
   ```json
   {
     "phone_number": "+224621234567",
     "code": "123456",
     "purpose": "login"
   }
   ```

3. **POST `/phone/complete-registration`** - Compléter l'inscription
   ```json
   {
     "phone_number": "+224621234567",
     "name": "Mamadou Diallo",
     "email": "mamadou@example.com", // optionnel
     "password": "motdepasse123",
     "password_confirmation": "motdepasse123"
   }
   ```

4. **POST `/phone/check`** - Vérifier si numéro existe
   ```json
   {
     "phone_number": "621234567",
     "country_code": "+224"
   }
   ```

5. **GET `/phone/countries`** - Liste des pays supportés

#### ✅ Routes API

**Fichier:** `routes/auth.php`

```php
Route::prefix('phone')->name('phone.')->group(function () {
    Route::post('send-code', [PhoneAuthController::class, 'sendCode']);
    Route::post('verify-code', [PhoneAuthController::class, 'verifyCode']);
    Route::post('complete-registration', [PhoneAuthController::class, 'completeRegistration']);
    Route::post('check', [PhoneAuthController::class, 'checkPhone']);
    Route::get('countries', [PhoneAuthController::class, 'getCountries']);
});
```

---

## 🔐 Sécurité Implémentée

### Rate Limiting

**Envoi de code:**
- Maximum **3 tentatives** par numéro toutes les **10 minutes**
- Évite le spam de SMS

**Vérification de code:**
- Maximum **5 tentatives** par numéro toutes les **10 minutes**
- Évite le brute force

### Expiration

- Les codes OTP expirent après **5 minutes**
- Les vérifications réussies sont valides **30 minutes** pour compléter l'inscription

### Validation

- Format de téléphone international validé: `^\+[1-9]\d{1,14}$`
- Code OTP à 6 chiffres
- Maximum 5 tentatives de vérification par code

### Tracking

- IP address enregistrée
- User agent enregistré
- Tentatives de vérification comptabilisées

---

## 📱 Flux d'Authentification

### Connexion (Login)

```
1. Utilisateur saisit son numéro → +224 621 234 567
2. Frontend envoie à POST /phone/send-code
3. Backend vérifie que le compte existe
4. Backend génère code OTP (ex: 847291)
5. Backend envoie SMS via Twilio
6. Utilisateur reçoit SMS: "Votre code est: 847291"
7. Utilisateur saisit le code
8. Frontend envoie à POST /phone/verify-code
9. Backend vérifie le code
10. Backend connecte l'utilisateur
11. Backend retourne token Sanctum + données user
```

### Inscription (Register)

```
1. Utilisateur saisit son numéro → +224 621 234 567
2. Frontend envoie à POST /phone/send-code (purpose: register)
3. Backend vérifie que le compte n'existe PAS
4. Backend génère code OTP
5. Backend envoie SMS
6. Utilisateur reçoit SMS et saisit le code
7. Frontend envoie à POST /phone/verify-code
8. Backend vérifie le code
9. Backend retourne { verified: true }
10. Frontend affiche formulaire d'inscription
11. Utilisateur remplit nom, email (optionnel), mot de passe
12. Frontend envoie à POST /phone/complete-registration
13. Backend crée l'utilisateur + patient + rôle
14. Backend connecte l'utilisateur
15. Backend retourne token Sanctum
```

---

## 🛠️ Configuration

### Variables d'Environnement

Ajouter dans `.env`:

```env
# SMS Provider (log, twilio, africas_talking)
SMS_PROVIDER=log

# Twilio (pour international)
TWILIO_ACCOUNT_SID=ACxxxxxxxxxxxxxxxxxxxxx
TWILIO_AUTH_TOKEN=xxxxxxxxxxxxxxxxxxxxxxxx
TWILIO_FROM_NUMBER=+15551234567

# Africa's Talking (pour Afrique)
AFRICAS_TALKING_USERNAME=sandbox
AFRICAS_TALKING_API_KEY=atsk_xxxxxxxxxxxxxxxxxxxxxxxx
AFRICAS_TALKING_FROM=CABINET
```

### Configuration `config/services.php`

```php
'sms' => [
    'provider' => env('SMS_PROVIDER', 'log'),

    'twilio' => [
        'account_sid' => env('TWILIO_ACCOUNT_SID'),
        'auth_token' => env('TWILIO_AUTH_TOKEN'),
        'from_number' => env('TWILIO_FROM_NUMBER'),
    ],

    'africas_talking' => [
        'username' => env('AFRICAS_TALKING_USERNAME'),
        'api_key' => env('AFRICAS_TALKING_API_KEY'),
        'from' => env('AFRICAS_TALKING_FROM'),
    ],
],
```

### Scheduler (Nettoyage des codes expirés)

Ajouter dans `app/Console/Kernel.php`:

```php
protected function schedule(Schedule $schedule)
{
    // Nettoyer les codes OTP expirés tous les jours à 3h du matin
    $schedule->call(function () {
        \App\Models\PhoneVerification::cleanupExpired();
    })->daily()->at('03:00');
}
```

---

## 🧪 Tests

### Test Manuel en Développement (Mode LOG)

Avec `SMS_PROVIDER=log`, les SMS ne sont pas envoyés mais loggés.

**Étape 1:** Envoyer code
```bash
curl -X POST http://localhost:8000/phone/send-code \
  -H "Content-Type: application/json" \
  -d '{"phone_number":"621234567","country_code":"+224","purpose":"login"}'
```

**Étape 2:** Récupérer le code dans les logs
```bash
tail -f storage/logs/laravel.log | grep "SMS"
```

Vous verrez:
```
[2025-11-10 15:30:00] local.INFO: 📱 SMS vers +224621234567: Votre code de vérification Cabinet Médical est: 847291
```

**Étape 3:** Vérifier le code
```bash
curl -X POST http://localhost:8000/phone/verify-code \
  -H "Content-Type: application/json" \
  -d '{"phone_number":"+224621234567","code":"847291","purpose":"login"}'
```

### Test avec Twilio (Production)

1. Créer un compte Twilio: https://www.twilio.com
2. Obtenir un numéro de téléphone
3. Configurer `.env` avec les credentials
4. Changer `SMS_PROVIDER=twilio`
5. Tester l'envoi

**Coût Twilio:**
- SMS international: ~0.05€ par SMS
- Numéro Twilio: ~1€/mois

### Test avec Africa's Talking (Afrique)

1. Créer un compte: https://africastalking.com
2. Obtenir API key
3. Configurer `.env`
4. Changer `SMS_PROVIDER=africas_talking`

**Avantages Africa's Talking:**
- Spécialisé pour l'Afrique
- Prix moins cher (~0.01€ par SMS en Afrique de l'Ouest)
- Support mobile money (M-Pesa, Orange Money)

---

## 📊 Exemples d'Utilisation

### Frontend Web (Vue.js)

```vue
<script setup>
import { ref } from 'vue';
import axios from 'axios';

const phoneNumber = ref('621234567');
const countryCode = ref('+224');
const code = ref('');
const step = ref(1); // 1=phone, 2=code

const sendCode = async () => {
  const response = await axios.post('/phone/send-code', {
    phone_number: phoneNumber.value,
    country_code: countryCode.value,
    purpose: 'login'
  });

  if (response.data.success) {
    step.value = 2; // Afficher formulaire code
  }
};

const verifyCode = async () => {
  const response = await axios.post('/phone/verify-code', {
    phone_number: `${countryCode.value}${phoneNumber.value}`,
    code: code.value,
    purpose: 'login'
  });

  if (response.data.success) {
    // Connecté! Rediriger vers dashboard
    window.location.href = '/dashboard';
  }
};
</script>

<template>
  <div v-if="step === 1">
    <select v-model="countryCode">
      <option value="+224">🇬🇳 Guinée (+224)</option>
      <option value="+225">🇨🇮 Côte d'Ivoire (+225)</option>
      <!-- Autres pays -->
    </select>
    <input v-model="phoneNumber" placeholder="621234567" />
    <button @click="sendCode">Envoyer code</button>
  </div>

  <div v-if="step === 2">
    <input v-model="code" placeholder="123456" maxlength="6" />
    <button @click="verifyCode">Vérifier</button>
  </div>
</template>
```

### Mobile React Native

```typescript
// src/services/phoneAuthService.ts
import axios from 'axios';

export const sendOtp = async (phoneNumber: string, countryCode: string) => {
  const response = await axios.post('/phone/send-code', {
    phone_number: phoneNumber,
    country_code: countryCode,
    purpose: 'login',
  });
  return response.data;
};

export const verifyOtp = async (phoneNumber: string, code: string) => {
  const response = await axios.post('/phone/verify-code', {
    phone_number: phoneNumber,
    code: code,
    purpose: 'login',
  });
  return response.data;
};
```

```tsx
// src/screens/PhoneLogin.tsx
import React, { useState } from 'react';
import { View, TextInput, Button } from 'react-native';
import { sendOtp, verifyOtp } from '../services/phoneAuthService';

export const PhoneLoginScreen = () => {
  const [phone, setPhone] = useState('');
  const [code, setCode] = useState('');
  const [step, setStep] = useState(1);

  const handleSendCode = async () => {
    await sendOtp(phone, '+224');
    setStep(2);
  };

  const handleVerify = async () => {
    const result = await verifyOtp(`+224${phone}`, code);
    if (result.success) {
      // Sauvegarder le token
      await AsyncStorage.setItem('token', result.token);
      // Naviguer vers le dashboard
      navigation.navigate('Dashboard');
    }
  };

  return (
    <View>
      {step === 1 && (
        <>
          <TextInput
            value={phone}
            onChangeText={setPhone}
            placeholder="621234567"
            keyboardType="phone-pad"
          />
          <Button title="Envoyer code" onPress={handleSendCode} />
        </>
      )}

      {step === 2 && (
        <>
          <TextInput
            value={code}
            onChangeText={setCode}
            placeholder="123456"
            keyboardType="number-pad"
            maxLength={6}
          />
          <Button title="Vérifier" onPress={handleVerify} />
        </>
      )}
    </View>
  );
};
```

---

## 🔍 Debugging

### Vérifier les logs

```bash
# Logs SMS
tail -f storage/logs/laravel.log | grep SMS

# Logs généraux
tail -f storage/logs/laravel.log
```

### Vérifier les codes OTP en base de données

```sql
SELECT * FROM phone_verifications
WHERE phone_number = '+224621234567'
ORDER BY created_at DESC
LIMIT 5;
```

### Tester un code manuellement

```bash
php artisan tinker

// Créer un code
$verification = \App\Models\PhoneVerification::createOrUpdate('+224621234567', 'login');
echo "Code: " . $verification->code;

// Vérifier un code
$verification->verify('123456'); // true ou false
```

---

## 🚀 Prochaines Étapes

### TODO Frontend Web
- [ ] Créer composant `PhoneInput` avec sélecteur pays
- [ ] Créer page `Login.vue` avec option téléphone
- [ ] Créer page `Register.vue` avec option téléphone
- [ ] Ajouter validation format téléphone côté client
- [ ] Ajouter timer countdown pour code (5 minutes)

### TODO Mobile React Native
- [ ] Créer écran `PhoneLoginScreen`
- [ ] Créer écran `PhoneRegisterScreen`
- [ ] Créer écran `OtpVerificationScreen`
- [ ] Ajouter support biométrie après connexion
- [ ] Gérer les erreurs réseau

### TODO Traductions
- [ ] Ajouter clés i18n pour auth téléphone (FR/DE/EN)
- [ ] Traduire messages d'erreur
- [ ] Traduire SMS OTP en plusieurs langues

### TODO Tests
- [ ] Tests unitaires PhoneVerification model
- [ ] Tests PhoneAuthController
- [ ] Tests end-to-end login par téléphone
- [ ] Tests SMS sending (mock)

---

## 💡 Bonnes Pratiques

### Format de Téléphone

✅ **Toujours stocker en format international**
```
+224621234567  ✅ Correct
224621234567   ❌ Manque le +
621234567      ❌ Manque le code pays
00224621234567 ❌ Utiliser + au lieu de 00
```

### Sécurité

✅ **DO:**
- Limiter les tentatives (rate limiting)
- Logger les tentatives échouées
- Expirer les codes rapidement (5 min)
- Nettoyer les anciens codes régulièrement
- Valider le format côté serveur ET client

❌ **DON'T:**
- Ne jamais exposer les codes dans les logs publics
- Ne jamais envoyer les codes par email (seulement SMS)
- Ne pas réutiliser les codes
- Ne pas permettre des codes prévisibles (123456, 000000)

### UX Mobile

✅ **Bonnes pratiques:**
- Auto-remplissage du code SMS (iOS/Android)
- Clavier numérique pour le code
- Timer visible (5 minutes restantes)
- Bouton "Renvoyer le code" après expiration
- Vérification automatique dès 6 chiffres saisis
- Support du copier-coller pour le code

---

## 📚 Ressources

### Services SMS Recommandés

**Pour l'Afrique:**
- [Africa's Talking](https://africastalking.com) - Meilleur pour Afrique
- [Infobip](https://www.infobip.com) - Global avec bon coverage Afrique
- [Vonage/Nexmo](https://www.vonage.com) - Alternative globale

**Pour International:**
- [Twilio](https://www.twilio.com) - Le plus populaire
- [AWS SNS](https://aws.amazon.com/sns/) - Si déjà sur AWS
- [MessageBird](https://www.messagebird.com) - Alternative européenne

### Prix Indicatifs (2025)

| Service | Guinée | Côte d'Ivoire | Europe |
|---------|--------|---------------|--------|
| Twilio | 0.05€ | 0.05€ | 0.08€ |
| Africa's Talking | 0.01€ | 0.01€ | N/A |
| Infobip | 0.03€ | 0.03€ | 0.06€ |

---

**Dernière mise à jour:** 10 novembre 2025
**Auteur:** Claude Code AI
**Version du Système:** v1.0.0
**Status:** ✅ Backend Complet - Frontend à développer
