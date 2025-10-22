# 📡 Guide de Broadcasting en Temps Réel - Salle d'Attente

## 🎯 Vue d'ensemble

Le système de salle d'attente utilise **Laravel Reverb** pour diffuser des mises à jour en temps réel à tous les clients connectés. Cela permet aux réceptionnistes et médecins de voir instantanément les changements dans la file d'attente.

## 🚀 Installation et Configuration

### 1. Variables d'environnement

Ajoutez ces variables dans votre fichier `.env`:

```env
BROADCAST_CONNECTION=reverb

REVERB_APP_ID=medical-app
REVERB_APP_KEY=local-key
REVERB_APP_SECRET=local-secret
REVERB_HOST=localhost
REVERB_PORT=8080
REVERB_SCHEME=http

VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### 2. Démarrer le serveur Reverb

Dans un terminal séparé, lancez le serveur Reverb:

```bash
php artisan reverb:start
```

Ou en mode debug:

```bash
php artisan reverb:start --debug
```

### 3. Compiler les assets frontend

```bash
npm run dev
# ou pour la production
npm run build
```

## 📢 Événements Broadcasting

### 1. `WaitingRoomUpdated`
Diffusé quand l'état global de la salle d'attente change.

**Canal:** `waiting-room`
**Données:**
```typescript
{
    stats: {
        waiting: number,
        in_consultation: number,
        completed: number,
        total: number,
        urgent: number
    },
    entries: WaitingRoomEntry[]
}
```

### 2. `PatientCheckedIn`
Diffusé quand un patient s'enregistre dans la salle d'attente.

**Canal:** `waiting-room`
**Données:**
```typescript
{
    waiting_room_id: number,
    patient_name: string,
    priority: 'low' | 'normal' | 'high' | 'urgent',
    queue_position: number,
    checked_in_at: string
}
```

### 3. `PatientCalled`
Diffusé quand un patient est appelé pour consultation.

**Canaux:** `waiting-room`, `waiting-room-display`
**Données:**
```typescript
{
    waiting_room_id: number,
    patient_name: string,
    doctor_name: string,
    queue_position: number
}
```

## 💻 Utilisation Frontend (Vue.js)

### Écouter les événements

```typescript
import { onMounted, onUnmounted } from 'vue';

onMounted(() => {
    // Écouter tous les événements de la salle d'attente
    window.Echo.channel('waiting-room')
        .listen('.waiting-room.updated', (data) => {
            console.log('Mise à jour de la salle d\'attente:', data);
            // Actualiser les données
        })
        .listen('.patient.checked-in', (data) => {
            console.log('Patient enregistré:', data);
            // Afficher une notification
        })
        .listen('.patient.called', (data) => {
            console.log('Patient appelé:', data);
            // Mettre à jour l'interface
        });
});

onUnmounted(() => {
    // Quitter le canal
    window.Echo.leave('waiting-room');
});
```

### Écran d'affichage public

Pour l'écran d'affichage dans la salle d'attente (sans authentification):

```typescript
window.Echo.channel('waiting-room-display')
    .listen('.patient.called', (data) => {
        // Afficher le nom du patient sur l'écran
        showPatientNotification(data.patient_name, data.doctor_name);
    });
```

## 🔧 Débogage

### 1. Vérifier que Reverb fonctionne

```bash
# Le serveur doit afficher:
# Reverb server started on 0.0.0.0:8080
```

### 2. Vérifier la connexion WebSocket

Ouvrez la console du navigateur:

```javascript
// Doit afficher: true
console.log(window.Echo.connector.pusher.connection.state === 'connected');
```

### 3. Logs Laravel

Les événements broadcast apparaissent dans les logs Laravel:

```bash
php artisan pail
# ou
tail -f storage/logs/laravel.log
```

## 📱 Exemple d'intégration

### Composant Salle d'Attente (simplifié)

```vue
<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue';
import { router } from '@inertiajs/vue3';

const waitingPatients = ref([]);

onMounted(() => {
    // Connexion au canal
    window.Echo.channel('waiting-room')
        .listen('.waiting-room.updated', (data) => {
            // Recharger uniquement les données de la salle d'attente
            router.reload({ only: ['waitingPatients'] });
        })
        .listen('.patient.called', (data) => {
            // Notification sonore ou visuelle
            playNotificationSound();
            showToast(`${data.patient_name} appelé(e) par ${data.doctor_name}`);
        });
});

onUnmounted(() => {
    window.Echo.leave('waiting-room');
});
</script>
```

## 🚨 Résolution de problèmes

### Erreur: "Connection refused" ou "WebSocket connection failed"
- Vérifiez que le serveur Reverb est démarré
- Vérifiez les ports dans `.env` (8080 par défaut)
- **Si vous n'utilisez pas les fonctionnalités temps réel**, vous pouvez désactiver Echo temporairement

### Désactiver Echo temporairement

Si vous n'avez pas besoin des fonctionnalités temps réel (notifications en direct, salle d'attente temps réel), vous pouvez désactiver Echo pour éviter les erreurs WebSocket:

**Fichier:** `resources/js/app.ts`

```typescript
import '../css/app.css';
import './bootstrap';
// import './echo'; // Temporairement désactivé - démarrer Reverb avec `php artisan reverb:start` pour réactiver
```

Puis rebuilder le frontend:
```bash
npm run build
# ou en développement
npm run dev
```

### Réactiver Echo

Pour réactiver les fonctionnalités temps réel:

1. Démarrer le serveur Reverb:
```bash
php artisan reverb:start
```

2. Décommenter l'import dans `resources/js/app.ts`:
```typescript
import './echo';
```

3. Rebuilder le frontend:
```bash
npm run build
```

### Les événements ne sont pas reçus
- Vérifiez que `BROADCAST_CONNECTION=reverb` dans `.env`
- Redémarrez le serveur Reverb
- Vérifiez la console du navigateur pour les erreurs
- Vérifiez que Echo est bien importé dans `app.ts`

### Les données ne sont pas actualisées
- Vérifiez que `router.reload()` est appelé dans les listeners
- Ou actualisez manuellement les données avec `router.visit()`

## 📚 Ressources

- [Documentation Laravel Reverb](https://reverb.laravel.com)
- [Documentation Laravel Broadcasting](https://laravel.com/docs/broadcasting)
- [Documentation Laravel Echo](https://github.com/laravel/echo)

## 🎯 Commandes utiles

```bash
# Démarrer Reverb
php artisan reverb:start

# Démarrer Reverb en debug
php artisan reverb:start --debug

# Tester la connexion
php artisan tinker
>>> broadcast(new \App\Events\WaitingRoomUpdated([], []));

# Compiler les assets
npm run dev

# Production
npm run build
```

---

**Note:** Pour la production, utilisez un serveur WebSocket dédié comme **Pusher** ou déployez Reverb avec **Supervisor** pour assurer sa disponibilité continue.
