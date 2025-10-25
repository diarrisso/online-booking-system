# Comptes de Test - Application Mobile

## Compte Patient (pour tester l'app mobile)

**Email:** `patient@example.com`
**Mot de passe:** `password`

## Autres Comptes (si besoin)

### Compte Admin
**Email:** `admin@cabinet.com`
**Mot de passe:** `Admin@123`

### Compte Docteur
**Email:** `docteur@cabinet.com`
**Mot de passe:** `Docteur@123`

### Compte Secrétaire
**Email:** `secretaire@cabinet.com`
**Mot de passe:** `Secretaire@123`

---

## URL de l'API

L'app mobile se connecte à:
```
http://172.24.56.219:8000/api/mobile
```

---

## Comment Tester

1. **Vérifier que le backend Laravel est démarré:**
   ```bash
   cd /home/masin/phpStormProjects/online-booking-system
   php artisan serve
   ```

2. **Scanner le QR code** avec Expo Go sur votre téléphone

3. **Se connecter** avec `patient@example.com` / `password`

4. **Tester les fonctionnalités:**
   - ✅ Navigation (Rendez-vous, Documents, Profil)
   - ✅ Réserver un rendez-vous
   - ✅ Voir les documents
   - ✅ Changer la langue (FR/DE/EN)
   - ✅ Dark mode
   - ✅ Biométrie (si disponible sur votre appareil)
   - ✅ Notifications (permissions requises)

---

**Date:** 24 Octobre 2025
