# Système de Messagerie et Vidéo Conférence

## 📧 Messagerie Patient-Médecin

### Fonctionnalités

- **Conversations privées** entre patients et médecins
- **Fil de discussion** avec historique complet
- **Messages non lus** avec compteur
- **Réponses** aux messages (threading)
- **Lien avec rendez-vous** (optionnel)
- **Recherche** de conversations
- **Interface responsive** avec dark mode

### Routes Disponibles

```
GET    /settings/messages                      - Liste des conversations
GET    /settings/messages/conversation/{user}  - Conversation avec un utilisateur
POST   /settings/messages                      - Envoyer un message
GET    /settings/messages/doctors              - Liste des médecins
POST   /settings/messages/{id}/read            - Marquer comme lu
GET    /settings/messages/unread-count         - Compteur non lus
```

### Utilisation Patient

1. Aller dans **Settings > Messages**
2. Cliquer sur **Nouveau Message**
3. Sélectionner un médecin
4. Écrire et envoyer le message
5. Voir les réponses dans la conversation

### Utilisation Médecin

1. Recevoir des notifications de nouveaux messages
2. Répondre aux patients depuis **Settings > Messages**
3. Voir l'historique complet des échanges
4. Lier des messages à des rendez-vous

### Modèle de Données

```php
Schema::create('messages', function (Blueprint $table) {
    $table->id();
    $table->foreignId('sender_id');       // Expéditeur
    $table->foreignId('recipient_id');    // Destinataire
    $table->string('subject')->nullable(); // Sujet
    $table->text('message');              // Contenu
    $table->boolean('is_read');           // Lu/non lu
    $table->timestamp('read_at')->nullable();
    $table->foreignId('parent_id')->nullable(); // Pour réponses
    $table->foreignId('appointment_id')->nullable(); // Lien RDV
    $table->timestamps();
});
```

---

## 🎥 Vidéo Conférence

### Fonctionnalités

- **Consultations vidéo** en ligne via Jitsi Meet
- **Planification** de conférences
- **Liens uniques** générés automatiquement
- **Statuts** : scheduled, active, completed, cancelled
- **Durée** enregistrée automatiquement
- **Notes** de consultation
- **Lien avec rendez-vous** (optionnel)
- **Interface full-screen** avec contrôles Jitsi

### Routes Disponibles

```
GET    /settings/video-conferences           - Liste des conférences
POST   /settings/video-conferences           - Créer une conférence
GET    /settings/video-conferences/upcoming  - Conférences à venir
GET    /settings/video-conferences/{id}      - Détails
GET    /settings/video-conferences/{id}/join - Rejoindre
POST   /settings/video-conferences/{id}/start  - Démarrer
POST   /settings/video-conferences/{id}/end    - Terminer
POST   /settings/video-conferences/{id}/cancel - Annuler
```

### Utilisation

#### Médecin (Hôte)

1. Aller dans **Settings > Video Conferences**
2. Cliquer sur **Planifier une Conférence**
3. Choisir date/heure et patient
4. Le lien Jitsi est généré automatiquement
5. Au moment du RDV, cliquer sur **Rejoindre**
6. Consultation vidéo lancée
7. Cliquer sur **Quitter** pour terminer

#### Patient

1. Voir les conférences programmées dans **Settings > Video Conferences**
2. Au moment du RDV, cliquer sur **Rejoindre**
3. La vidéo conférence démarre
4. Communiquer avec le médecin
5. Le médecin termine la conférence

### Modèle de Données

```php
Schema::create('video_conferences', function (Blueprint $table) {
    $table->id();
    $table->foreignId('appointment_id')->nullable();
    $table->string('meeting_id')->unique();     // ID unique
    $table->string('meeting_link');             // Lien Jitsi
    $table->foreignId('host_id');               // Médecin hôte
    $table->foreignId('patient_id');            // Patient
    $table->timestamp('scheduled_at');          // Programmé pour
    $table->timestamp('started_at')->nullable(); // Démarré à
    $table->timestamp('ended_at')->nullable();   // Terminé à
    $table->integer('duration_minutes')->nullable(); // Durée
    $table->enum('status', ['scheduled', 'active', 'completed', 'cancelled']);
    $table->string('meeting_password')->nullable();
    $table->text('notes')->nullable();
    $table->timestamps();
});
```

### Technologie - Jitsi Meet

- **Serveur gratuit** : meet.jit.si
- **Pas d'installation** requise
- **Sécurisé** : connexion HTTPS
- **Fonctionnalités** :
  - Audio/Vidéo HD
  - Partage d'écran
  - Chat intégré
  - Enregistrement (si configuré)
  - Effets de fond
  - Levée de main

### Configuration Personnalisée (Optionnel)

Pour utiliser votre propre serveur Jitsi :

1. Installer Jitsi Meet sur votre serveur
2. Configurer dans `.env` :

```env
JITSI_DOMAIN=meet.votre-domaine.com
```

3. Le système utilisera automatiquement votre domaine

---

## 🔧 Installation & Migration

```bash
# Exécuter les migrations
php artisan migrate

# Générer des données de test avec les seeders
php artisan db:seed --class=MessageSeeder
php artisan db:seed --class=VideoConferenceSeeder

# Ou générer toutes les données
php artisan db:seed

# Alternative : Utiliser les factories directement
php artisan tinker
Message::factory(50)->create();
VideoConference::factory(20)->scheduled()->create();
VideoConference::factory(5)->active()->create();
VideoConference::factory(10)->completed()->create();
```

### Seeders Disponibles

**MessageSeeder** génère :
- 10 conversations complètes entre patients et médecins avec réponses
- 5 messages non lus de patients
- 8 messages lus sans réponses
- 6 messages de rappel envoyés par les médecins

**VideoConferenceSeeder** génère :
- 15 conférences programmées (futures)
- 5 conférences programmées pour aujourd'hui
- 3 conférences actives (en cours)
- 20 conférences terminées avec durées variées
- 7 conférences annulées
- 10 conférences liées à des rendez-vous existants

---

## 📱 Accès aux Fonctionnalités

### Menu Settings

Les deux fonctionnalités sont accessibles via :

```
Settings > Messages
Settings > Video Conferences
```

### Navigation

- **Messages** : Icône Message dans le menu
- **Video Conferences** : Icône Video dans le menu

---

## 🎨 Interface Utilisateur

### Messages
- **Liste** : Conversations avec badges de messages non lus
- **Conversation** : Chat style WhatsApp avec bulles
- **Dark Mode** : Support complet
- **Responsive** : Mobile-friendly

### Vidéo Conférence
- **Liste** : Cartes avec statuts colorés
- **Room** : Full-screen avec contrôles Jitsi
- **Dark Mode** : Support complet
- **Responsive** : Desktop recommandé pour vidéo

---

## 🔐 Sécurité

### Messages
- ✅ Authentification requise
- ✅ Un utilisateur ne voit que ses messages
- ✅ Vérification expéditeur/destinataire

### Vidéo Conférence
- ✅ Authentification requise
- ✅ Vérification hôte/patient
- ✅ Liens uniques par conférence
- ✅ Mot de passe optionnel

---

## 📊 Statistiques

### Messages
- Compteur de messages non lus
- Historique complet des conversations
- Tracking de lecture des messages

### Vidéo Conférence
- Durée des consultations
- Historique des conférences
- Statuts en temps réel
- Notes de consultation

---

## 🚀 Évolutions Futures

### Messages
- [ ] Pièces jointes
- [ ] Notifications email/SMS
- [ ] Messages groupés
- [ ] Archivage automatique

### Vidéo Conférence
- [ ] Enregistrement des consultations
- [ ] Salle d'attente virtuelle
- [ ] Notifications avant RDV
- [ ] Intégration calendrier
- [ ] Invitations multiples

---

## 📞 Support

Pour toute question ou problème :
- Vérifier les logs Laravel : `storage/logs/laravel.log`
- Vérifier la console navigateur pour erreurs JS
- Tester la connexion Jitsi : https://meet.jit.si/test

---

## 📝 Exemples de Code

### Envoyer un message programmatiquement

```php
use App\Models\Message;

Message::create([
    'sender_id' => $doctor->id,
    'recipient_id' => $patient->user_id,
    'subject' => 'Résultats d\'analyses',
    'message' => 'Vos résultats sont disponibles.',
]);
```

### Créer une vidéo conférence

```php
use App\Models\VideoConference;

$conference = VideoConference::create([
    'host_id' => $doctor->user_id,
    'patient_id' => $patient->id,
    'scheduled_at' => now()->addHours(2),
    'notes' => 'Consultation de suivi',
]);

$link = $conference->generateMeetingLink();
```

### Marquer message comme lu

```php
$message = Message::find($id);
$message->markAsRead();
```

### Terminer une conférence

```php
$conference = VideoConference::find($id);
$conference->end(); // Enregistre durée et statut
```

---

**Version**: 1.0
**Date**: 2025-10-12
**Auteur**: Système de Gestion Cabinet Médical
