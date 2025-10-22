# Documentation - Système de Consultation Médicale

## 📋 Table des Matières

1. [Vue d'ensemble](#vue-densemble)
2. [Architecture](#architecture)
3. [Base de données](#base-de-données)
4. [Backend - Laravel](#backend---laravel)
5. [Frontend - Vue.js](#frontend---vuejs)
6. [Flux de travail](#flux-de-travail)
7. [API Endpoints](#api-endpoints)
8. [Sécurité](#sécurité)
9. [Guide d'utilisation](#guide-dutilisation)
10. [Maintenance et évolution](#maintenance-et-évolution)

---

## Vue d'ensemble

### Objectif
Le système de consultation permet aux médecins de :
- Démarrer et gérer des consultations en temps réel
- Enregistrer des notes médicales complètes
- Capturer les signes vitaux des patients
- Communiquer instantanément avec les secrétaires
- Demander des actions (prescriptions, rendez-vous, certificats)

### Fonctionnalités principales
- ✅ Prise de notes en temps réel avec sauvegarde automatique
- ✅ Enregistrement des signes vitaux
- ✅ Messagerie interne médecin ↔ secrétaire
- ✅ Actions rapides (prescription, RDV, certificat, urgent)
- ✅ Historique complet des consultations
- ✅ Liaison automatique patient-rendez-vous-consultation

---

## Architecture

### Stack technique
- **Backend**: Laravel 11, PHP 8.2+
- **Frontend**: Vue 3 (Composition API) + TypeScript + Inertia.js
- **UI**: Tailwind CSS + shadcn/ui components
- **Base de données**: MySQL 8.0
- **Authentification**: Laravel Fortify avec middleware de rôles

### Structure des dossiers

```
app/
├── Http/Controllers/Doctor/
│   └── ConsultationController.php      # Gestion des consultations
├── Models/
│   ├── Consultation.php                # Modèle consultation
│   └── InternalMessage.php             # Modèle messagerie interne
database/
├── migrations/
│   ├── 2025_10_20_194216_create_consultations_table.php
│   └── 2025_10_20_194216_create_internal_messages_table.php
resources/js/
├── pages/Doctor/
│   ├── Consultation/
│   │   └── InProgress.vue              # Interface de consultation
│   └── Appointments/
│       └── Show.vue                    # Détails RDV (avec bouton démarrer)
routes/
└── doctor.php                          # Routes médecin
```

---

## Base de données

### Table `consultations`

Stocke toutes les informations d'une consultation médicale.

```sql
CREATE TABLE consultations (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    appointment_id BIGINT UNSIGNED NOT NULL,
    doctor_id BIGINT UNSIGNED NOT NULL,
    patient_id BIGINT UNSIGNED NOT NULL,

    -- Informations médicales
    chief_complaint TEXT NULL,          -- Motif de consultation
    symptoms TEXT NULL,                 -- Symptômes
    diagnosis TEXT NULL,                -- Diagnostic
    treatment_plan TEXT NULL,           -- Plan de traitement
    notes TEXT NULL,                    -- Notes privées du médecin
    prescriptions_notes TEXT NULL,      -- Notes prescriptions à faire
    follow_up_notes TEXT NULL,          -- Notes de suivi
    next_appointment_date DATE NULL,    -- Prochain RDV suggéré

    -- Signes vitaux (JSON)
    vital_signs JSON NULL,              -- {blood_pressure, temperature, heart_rate, weight, height}

    -- Suivi temporel
    started_at TIMESTAMP NULL,          -- Début consultation
    completed_at TIMESTAMP NULL,        -- Fin consultation
    duration_minutes INT NULL,          -- Durée en minutes

    -- Statut
    status ENUM('in_progress', 'completed', 'cancelled') DEFAULT 'in_progress',

    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE
);
```

**Exemple de signes vitaux (JSON):**
```json
{
    "blood_pressure": "120/80",
    "temperature": "37.2",
    "heart_rate": "75",
    "weight": "70.5",
    "height": "175"
}
```

### Table `internal_messages`

Système de messagerie interne entre médecins et secrétaires.

```sql
CREATE TABLE internal_messages (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,

    -- Expéditeur / Destinataire
    from_user_id BIGINT UNSIGNED NOT NULL,
    to_user_id BIGINT UNSIGNED NULL,    -- Secrétaire spécifique (optionnel)
    to_role VARCHAR(255) NULL,          -- Ou rôle ('secretary', 'admin')

    -- Contexte
    patient_id BIGINT UNSIGNED NULL,
    appointment_id BIGINT UNSIGNED NULL,
    consultation_id BIGINT UNSIGNED NULL,

    -- Message
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal',
    type ENUM('general', 'prescription', 'appointment', 'certificate', 'urgent') DEFAULT 'general',

    -- Suivi
    read_at TIMESTAMP NULL,             -- Quand le message a été lu
    processed_at TIMESTAMP NULL,        -- Quand l'action a été traitée
    processed_by BIGINT UNSIGNED NULL,  -- Qui a traité
    response TEXT NULL,                 -- Réponse de la secrétaire

    created_at TIMESTAMP,
    updated_at TIMESTAMP,

    FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (to_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (consultation_id) REFERENCES consultations(id) ON DELETE CASCADE,
    FOREIGN KEY (processed_by) REFERENCES users(id),

    INDEX idx_to_user_read (to_user_id, read_at),
    INDEX idx_to_role_read (to_role, read_at),
    INDEX idx_created (created_at)
);
```

---

## Backend - Laravel

### Modèle `Consultation`

**Fichier**: `app/Models/Consultation.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    protected $fillable = [
        'appointment_id',
        'doctor_id',
        'patient_id',
        'chief_complaint',
        'symptoms',
        'diagnosis',
        'treatment_plan',
        'notes',
        'prescriptions_notes',
        'follow_up_notes',
        'next_appointment_date',
        'vital_signs',
        'started_at',
        'completed_at',
        'duration_minutes',
        'status',
    ];

    protected $casts = [
        'vital_signs' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'next_appointment_date' => 'date',
    ];

    // Relations
    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function internalMessages(): HasMany
    {
        return $this->hasMany(InternalMessage::class);
    }
}
```

### Modèle `InternalMessage`

**Fichier**: `app/Models/InternalMessage.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternalMessage extends Model
{
    protected $fillable = [
        'from_user_id',
        'to_user_id',
        'to_role',
        'patient_id',
        'appointment_id',
        'consultation_id',
        'subject',
        'message',
        'priority',
        'type',
        'read_at',
        'processed_at',
        'processed_by',
        'response',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    // Relations
    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    // Méthodes helper
    public function markAsRead(): void
    {
        if (!$this->read_at) {
            $this->update(['read_at' => now()]);
        }
    }

    public function markAsProcessed(int $userId, ?string $response = null): void
    {
        $this->update([
            'processed_at' => now(),
            'processed_by' => $userId,
            'response' => $response,
        ]);
    }

    public function isUnread(): bool
    {
        return is_null($this->read_at);
    }

    public function isProcessed(): bool
    {
        return !is_null($this->processed_at);
    }
}
```

### Controller `ConsultationController`

**Fichier**: `app/Http/Controllers/Doctor/ConsultationController.php`

#### Méthode `start()` - Démarrer une consultation

```php
/**
 * Start or continue a consultation
 *
 * @param Request $request
 * @param Appointment $appointment
 * @return \Inertia\Response
 */
public function start(Request $request, Appointment $appointment)
{
    $user = $request->user();
    $doctor = Doctor::where('user_id', $user->id)->first();

    if (!$doctor) {
        abort(403, 'Doctor profile not found');
    }

    // Vérifier que le RDV appartient au médecin
    if ($appointment->doctor_id !== $doctor->id) {
        abort(403, 'You do not have access to this appointment');
    }

    // Trouver ou créer la consultation
    $consultation = Consultation::firstOrCreate(
        ['appointment_id' => $appointment->id],
        [
            'doctor_id' => $doctor->id,
            'patient_id' => $appointment->patient_id,
            'started_at' => now(),
            'status' => 'in_progress',
        ]
    );

    // Charger le patient avec historique complet
    $patient = Patient::with([
        'user',
        'insurances',
        'medicalRecords' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id)
                ->orderBy('record_date', 'desc')
                ->limit(5);
        },
        'prescriptions' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id)
                ->orderBy('prescription_date', 'desc')
                ->limit(5);
        },
        'appointments' => function ($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id)
                ->orderBy('appointment_date', 'desc')
                ->limit(10);
        },
    ])->find($appointment->patient_id);

    // Récupérer les secrétaires pour la messagerie
    $secretaries = User::whereHas('roles', function ($q) {
        $q->where('name', 'secretary');
    })->get();

    // Messages récents pour ce patient
    $recentMessages = InternalMessage::where('from_user_id', $user->id)
        ->where('patient_id', $patient->id)
        ->with(['toUser', 'processedBy'])
        ->orderBy('created_at', 'desc')
        ->limit(10)
        ->get();

    return Inertia::render('Doctor/Consultation/InProgress', [
        'consultation' => $consultation,
        'appointment' => $appointment->load(['appointmentType', 'timeSlot']),
        'patient' => $patient,
        'secretaries' => $secretaries,
        'recentMessages' => $recentMessages,
    ]);
}
```

#### Méthode `update()` - Sauvegarder les notes (AJAX)

```php
/**
 * Update consultation notes in real-time
 *
 * @param Request $request
 * @param Consultation $consultation
 * @return \Illuminate\Http\JsonResponse
 */
public function update(Request $request, Consultation $consultation)
{
    $user = $request->user();
    $doctor = Doctor::where('user_id', $user->id)->first();

    if (!$doctor || $consultation->doctor_id !== $doctor->id) {
        abort(403);
    }

    $validated = $request->validate([
        'chief_complaint' => 'nullable|string',
        'symptoms' => 'nullable|string',
        'diagnosis' => 'nullable|string',
        'treatment_plan' => 'nullable|string',
        'notes' => 'nullable|string',
        'prescriptions_notes' => 'nullable|string',
        'follow_up_notes' => 'nullable|string',
        'next_appointment_date' => 'nullable|date',
        'vital_signs' => 'nullable|array',
    ]);

    $consultation->update($validated);

    return response()->json([
        'success' => true,
        'message' => 'Consultation mise à jour',
        'consultation' => $consultation->fresh(),
    ]);
}
```

#### Méthode `complete()` - Terminer la consultation

```php
/**
 * Complete the consultation
 *
 * @param Request $request
 * @param Consultation $consultation
 * @return \Illuminate\Http\RedirectResponse
 */
public function complete(Request $request, Consultation $consultation)
{
    $user = $request->user();
    $doctor = Doctor::where('user_id', $user->id)->first();

    if (!$doctor || $consultation->doctor_id !== $doctor->id) {
        abort(403);
    }

    $validated = $request->validate([
        'chief_complaint' => 'nullable|string',
        'symptoms' => 'nullable|string',
        'diagnosis' => 'required|string',  // Obligatoire pour terminer
        'treatment_plan' => 'nullable|string',
        'notes' => 'nullable|string',
        'prescriptions_notes' => 'nullable|string',
        'follow_up_notes' => 'nullable|string',
        'next_appointment_date' => 'nullable|date',
        'vital_signs' => 'nullable|array',
    ]);

    // Calculer la durée
    $startedAt = $consultation->started_at;
    $completedAt = now();
    $durationMinutes = $startedAt->diffInMinutes($completedAt);

    $consultation->update(array_merge($validated, [
        'completed_at' => $completedAt,
        'duration_minutes' => $durationMinutes,
        'status' => 'completed',
    ]));

    // Mettre à jour le statut du RDV
    $consultation->appointment()->update([
        'status' => 'completed',
    ]);

    return redirect()
        ->route('doctor.dashboard')
        ->with('success', 'Consultation terminée avec succès');
}
```

#### Méthode `sendMessage()` - Envoyer un message à la secrétaire

```php
/**
 * Send internal message to secretary
 *
 * @param Request $request
 * @param Consultation $consultation
 * @return \Illuminate\Http\JsonResponse
 */
public function sendMessage(Request $request, Consultation $consultation)
{
    $user = $request->user();
    $doctor = Doctor::where('user_id', $user->id)->first();

    if (!$doctor || $consultation->doctor_id !== $doctor->id) {
        abort(403);
    }

    $validated = $request->validate([
        'to_user_id' => 'nullable|exists:users,id',
        'to_role' => 'nullable|string|in:secretary,admin',
        'subject' => 'required|string|max:255',
        'message' => 'required|string',
        'priority' => 'required|in:low,normal,high,urgent',
        'type' => 'required|in:general,prescription,appointment,certificate,urgent',
    ]);

    $message = InternalMessage::create([
        'from_user_id' => $user->id,
        'to_user_id' => $validated['to_user_id'] ?? null,
        'to_role' => $validated['to_role'] ?? 'secretary',
        'patient_id' => $consultation->patient_id,
        'appointment_id' => $consultation->appointment_id,
        'consultation_id' => $consultation->id,
        'subject' => $validated['subject'],
        'message' => $validated['message'],
        'priority' => $validated['priority'],
        'type' => $validated['type'],
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Message envoyé à la secrétaire',
        'internal_message' => $message->load(['toUser', 'patient']),
    ]);
}
```

#### Méthode `history()` - Historique des consultations

```php
/**
 * Get consultation history for a patient
 *
 * @param Request $request
 * @param Patient $patient
 * @return \Illuminate\Http\JsonResponse
 */
public function history(Request $request, Patient $patient)
{
    $user = $request->user();
    $doctor = Doctor::where('user_id', $user->id)->first();

    if (!$doctor) {
        abort(403);
    }

    $consultations = Consultation::where('doctor_id', $doctor->id)
        ->where('patient_id', $patient->id)
        ->with(['appointment.appointmentType'])
        ->orderBy('started_at', 'desc')
        ->paginate(10);

    return response()->json($consultations);
}
```

### Routes

**Fichier**: `routes/doctor.php`

```php
use App\Http\Controllers\Doctor\ConsultationController;

Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {

    // Consultations
    Route::get('/consultations/{appointment}/start', [ConsultationController::class, 'start'])
        ->name('consultations.start');

    Route::patch('/consultations/{consultation}', [ConsultationController::class, 'update'])
        ->name('consultations.update');

    Route::post('/consultations/{consultation}/complete', [ConsultationController::class, 'complete'])
        ->name('consultations.complete');

    Route::post('/consultations/{consultation}/message', [ConsultationController::class, 'sendMessage'])
        ->name('consultations.send-message');

    Route::get('/patients/{patient}/consultations', [ConsultationController::class, 'history'])
        ->name('patients.consultations');
});
```

---

## Frontend - Vue.js

### Composant `InProgress.vue`

**Fichier**: `resources/js/pages/Doctor/Consultation/InProgress.vue`

#### Structure des interfaces TypeScript

```typescript
interface VitalSigns {
  blood_pressure?: string
  temperature?: string
  heart_rate?: string
  weight?: string
  height?: string
}

interface Consultation {
  id: number
  appointment_id: number
  doctor_id: number
  patient_id: number
  chief_complaint?: string
  symptoms?: string
  diagnosis?: string
  treatment_plan?: string
  notes?: string
  prescriptions_notes?: string
  follow_up_notes?: string
  next_appointment_date?: string
  vital_signs?: VitalSigns
  started_at: string
  status: string
}

interface Patient {
  id: number
  first_name: string
  last_name: string
  date_of_birth: string
  gender: string
  user: {
    email: string
    phone?: string
  }
  insurances: any[]
  medicalRecords: any[]
  prescriptions: any[]
  appointments: any[]
}

interface Appointment {
  id: number
  appointment_date: string
  appointment_time: string
  status: string
  appointmentType: {
    name: string
    duration: number
  }
  timeSlot: {
    start_time: string
    end_time: string
  }
}

interface Secretary {
  id: number
  name: string
  email: string
}

interface InternalMessage {
  id: number
  subject: string
  message: string
  priority: string
  type: string
  created_at: string
}
```

#### Fonctionnalités principales

**1. Auto-save (sauvegarde automatique)**

```typescript
const autoSaveInterval = ref<number | null>(null)
const lastSaved = ref<Date | null>(null)

const startAutoSave = () => {
  autoSaveInterval.value = window.setInterval(() => {
    saveConsultation()
  }, 30000) // Toutes les 30 secondes
}

const saveConsultation = () => {
  consultationForm.patch(route('doctor.consultations.update', props.consultation.id), {
    preserveScroll: true,
    onSuccess: () => {
      lastSaved.value = new Date()
    },
  })
}

onMounted(() => {
  startAutoSave()
})

onUnmounted(() => {
  if (autoSaveInterval.value) {
    clearInterval(autoSaveInterval.value)
  }
})
```

**2. Formulaire de consultation**

```typescript
const consultationForm = useForm({
  chief_complaint: props.consultation.chief_complaint || '',
  symptoms: props.consultation.symptoms || '',
  diagnosis: props.consultation.diagnosis || '',
  treatment_plan: props.consultation.treatment_plan || '',
  notes: props.consultation.notes || '',
  prescriptions_notes: props.consultation.prescriptions_notes || '',
  follow_up_notes: props.consultation.follow_up_notes || '',
  next_appointment_date: props.consultation.next_appointment_date || '',
  vital_signs: {
    blood_pressure: props.consultation.vital_signs?.blood_pressure || '',
    temperature: props.consultation.vital_signs?.temperature || '',
    heart_rate: props.consultation.vital_signs?.heart_rate || '',
    weight: props.consultation.vital_signs?.weight || '',
    height: props.consultation.vital_signs?.height || '',
  },
})
```

**3. Terminer la consultation**

```typescript
const completeConsultation = () => {
  if (!consultationForm.diagnosis) {
    alert('Le diagnostic est requis pour terminer la consultation')
    return
  }

  if (confirm('Êtes-vous sûr de vouloir terminer cette consultation ?')) {
    consultationForm.post(route('doctor.consultations.complete', props.consultation.id))
  }
}
```

**4. Messagerie interne**

```typescript
const messageForm = useForm({
  to_user_id: null as number | null,
  to_role: 'secretary',
  subject: '',
  message: '',
  priority: 'normal',
  type: 'general',
})

const showMessagePanel = ref(false)

const quickMessage = (type: string) => {
  showMessagePanel.value = true
  messageForm.type = type

  const subjects: Record<string, string> = {
    prescription: 'Prescription à préparer',
    appointment: 'Nouveau rendez-vous à planifier',
    certificate: 'Certificat médical à rédiger',
    urgent: 'Action urgente requise',
  }

  messageForm.subject = subjects[type] || ''
}

const sendMessage = () => {
  messageForm.post(route('doctor.consultations.send-message', props.consultation.id), {
    preserveScroll: true,
    onSuccess: () => {
      messageForm.reset()
      showMessagePanel.value = false
    },
  })
}
```

#### Structure du template

```vue
<template>
  <div class="min-h-screen bg-background p-4 md:p-6 lg:p-8">
    <!-- Header avec boutons Sauvegarder / Terminer -->
    <div class="mb-6 flex items-center justify-between">
      <div>
        <h1 class="text-3xl font-bold">Consultation en cours</h1>
        <p class="text-muted-foreground">
          Commencée à {{ new Date(consultation.started_at).toLocaleTimeString('fr-FR') }}
        </p>
      </div>
      <div class="flex items-center gap-3">
        <div v-if="lastSaved">
          Sauvegardé à {{ formatTime(lastSaved) }}
        </div>
        <Button @click="saveConsultation">Sauvegarder</Button>
        <Button @click="completeConsultation">Terminer</Button>
      </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
      <!-- Colonne principale (2/3) -->
      <div class="lg:col-span-2 space-y-6">
        <!-- Informations patient -->
        <Card>...</Card>

        <!-- Signes vitaux -->
        <Card>
          <CardContent>
            <Input v-model="consultationForm.vital_signs.blood_pressure" />
            <Input v-model="consultationForm.vital_signs.temperature" />
            <!-- ... -->
          </CardContent>
        </Card>

        <!-- Notes de consultation -->
        <Card>
          <CardContent>
            <Textarea v-model="consultationForm.chief_complaint" />
            <Textarea v-model="consultationForm.symptoms" />
            <Textarea v-model="consultationForm.diagnosis" />
            <!-- ... -->
          </CardContent>
        </Card>
      </div>

      <!-- Sidebar (1/3) -->
      <div class="space-y-6">
        <!-- Actions rapides -->
        <Card>
          <CardContent>
            <Button @click="quickMessage('prescription')">
              💊 Prescription
            </Button>
            <Button @click="quickMessage('appointment')">
              📅 Nouveau RDV
            </Button>
            <Button @click="quickMessage('certificate')">
              📄 Certificat
            </Button>
            <Button @click="quickMessage('urgent')">
              🚨 Urgent
            </Button>
          </CardContent>
        </Card>

        <!-- Panneau de message -->
        <Card v-if="showMessagePanel">
          <CardContent>
            <Select v-model="messageForm.to_user_id">...</Select>
            <Select v-model="messageForm.type">...</Select>
            <Select v-model="messageForm.priority">...</Select>
            <Input v-model="messageForm.subject" />
            <Textarea v-model="messageForm.message" />
            <Button @click="sendMessage">Envoyer</Button>
          </CardContent>
        </Card>

        <!-- Messages récents -->
        <Card v-if="recentMessages.length > 0">
          <CardContent>
            <div v-for="msg in recentMessages" :key="msg.id">
              {{ msg.subject }}
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  </div>
</template>
```

---

## Flux de travail

### 1. Démarrage d'une consultation

```
┌─────────────────┐
│ Doctor views    │
│ Appointment     │
│ (Show.vue)      │
└────────┬────────┘
         │
         ▼
┌─────────────────────────────────┐
│ Click "Démarrer la consultation"│
│ route('doctor.consultations.    │
│       start', appointment.id)   │
└────────┬────────────────────────┘
         │
         ▼
┌─────────────────────────────────────┐
│ ConsultationController::start()     │
│ - Verify doctor owns appointment    │
│ - Find or create Consultation       │
│ - Load patient with history         │
│ - Load secretaries                  │
│ - Load recent messages              │
└────────┬────────────────────────────┘
         │
         ▼
┌──────────────────────────┐
│ Render InProgress.vue    │
│ - Patient info           │
│ - Vital signs form       │
│ - Consultation notes     │
│ - Quick actions sidebar  │
│ - Auto-save starts       │
└──────────────────────────┘
```

### 2. Prise de notes et sauvegarde

```
┌──────────────────────┐
│ Doctor types notes   │
└──────┬───────────────┘
       │
       ▼ (every 30s)
┌────────────────────────────┐
│ Auto-save triggered        │
│ PATCH /consultations/{id}  │
└────────┬───────────────────┘
         │
         ▼
┌─────────────────────────────────┐
│ ConsultationController::update()│
│ - Validate input                │
│ - Update consultation record    │
│ - Return success + timestamp    │
└────────┬────────────────────────┘
         │
         ▼
┌───────────────────────────┐
│ Display "Sauvegardé à XX:XX"│
└───────────────────────────┘
```

### 3. Envoi d'un message interne

```
┌──────────────────────────┐
│ Doctor clicks quick action│
│ (e.g., "Prescription")    │
└──────┬───────────────────┘
       │
       ▼
┌─────────────────────────────┐
│ Message panel opens         │
│ - Type pre-filled           │
│ - Subject suggested         │
│ - Doctor fills details      │
└──────┬──────────────────────┘
       │
       ▼
┌──────────────────────────────────┐
│ Click "Envoyer"                  │
│ POST /consultations/{id}/message │
└──────┬───────────────────────────┘
       │
       ▼
┌────────────────────────────────────┐
│ ConsultationController::sendMessage│
│ - Validate input                   │
│ - Create InternalMessage           │
│ - Link to patient/appt/consultation│
│ - Return success                   │
└──────┬─────────────────────────────┘
       │
       ▼
┌──────────────────────────────┐
│ Message added to recent list │
│ Panel closes                 │
└──────────────────────────────┘
```

### 4. Finalisation de la consultation

```
┌─────────────────────────┐
│ Doctor clicks "Terminer"│
└────────┬────────────────┘
         │
         ▼
┌──────────────────────────┐
│ Check diagnosis required │
└────────┬─────────────────┘
         │
         ▼ (confirmed)
┌─────────────────────────────────┐
│ POST /consultations/{id}/complete│
└────────┬────────────────────────┘
         │
         ▼
┌─────────────────────────────────────┐
│ ConsultationController::complete()  │
│ - Validate (diagnosis required)     │
│ - Calculate duration                │
│ - Update consultation status        │
│ - Update appointment status         │
│ - Redirect to dashboard             │
└────────┬────────────────────────────┘
         │
         ▼
┌────────────────────────────┐
│ Redirect to doctor.dashboard│
│ with success message        │
└────────────────────────────┘
```

---

## API Endpoints

### Routes de consultation

| Méthode | URI | Action | Description |
|---------|-----|--------|-------------|
| GET | `/doctor/consultations/{appointment}/start` | `start` | Démarrer/reprendre une consultation |
| PATCH | `/doctor/consultations/{consultation}` | `update` | Sauvegarder les notes (AJAX) |
| POST | `/doctor/consultations/{consultation}/complete` | `complete` | Terminer la consultation |
| POST | `/doctor/consultations/{consultation}/message` | `sendMessage` | Envoyer un message interne |
| GET | `/doctor/patients/{patient}/consultations` | `history` | Historique consultations patient |

### Exemples de requêtes

#### 1. Sauvegarder les notes (AJAX)

```javascript
// Request
PATCH /doctor/consultations/123
Content-Type: application/json

{
  "chief_complaint": "Douleur abdominale",
  "symptoms": "Nausées, vomissements depuis 2 jours",
  "diagnosis": "Gastro-entérite aiguë",
  "treatment_plan": "Repos, hydratation, anti-émétiques",
  "notes": "Patient déshydraté, pas de signe de gravité",
  "vital_signs": {
    "blood_pressure": "120/80",
    "temperature": "38.2",
    "heart_rate": "85"
  }
}

// Response
{
  "success": true,
  "message": "Consultation mise à jour",
  "consultation": {
    "id": 123,
    "chief_complaint": "Douleur abdominale",
    // ...
    "updated_at": "2025-10-20T14:30:00Z"
  }
}
```

#### 2. Envoyer un message interne

```javascript
// Request
POST /doctor/consultations/123/message
Content-Type: application/json

{
  "to_user_id": 5,  // ID de la secrétaire (optionnel)
  "to_role": "secretary",
  "subject": "Prescription à préparer",
  "message": "Préparer ordonnance : Doliprane 1g, 3x/jour pendant 5 jours",
  "priority": "normal",
  "type": "prescription"
}

// Response
{
  "success": true,
  "message": "Message envoyé à la secrétaire",
  "internal_message": {
    "id": 456,
    "from_user_id": 2,
    "to_user_id": 5,
    "patient_id": 78,
    "appointment_id": 90,
    "consultation_id": 123,
    "subject": "Prescription à préparer",
    "message": "Préparer ordonnance : Doliprane 1g...",
    "priority": "normal",
    "type": "prescription",
    "read_at": null,
    "processed_at": null,
    "created_at": "2025-10-20T14:35:00Z"
  }
}
```

#### 3. Terminer la consultation

```javascript
// Request
POST /doctor/consultations/123/complete
Content-Type: application/json

{
  "chief_complaint": "Douleur abdominale",
  "symptoms": "Nausées, vomissements depuis 2 jours",
  "diagnosis": "Gastro-entérite aiguë",  // OBLIGATOIRE
  "treatment_plan": "Repos, hydratation, anti-émétiques",
  "prescriptions_notes": "Doliprane 1g si douleur",
  "follow_up_notes": "Revoir dans 1 semaine si symptômes persistent",
  "next_appointment_date": "2025-10-27"
}

// Response
HTTP 302 Redirect to /doctor/dashboard
Session flash: "Consultation terminée avec succès"
```

---

## Sécurité

### 1. Contrôle d'accès

**Middleware de rôle** : Toutes les routes de consultation nécessitent :
```php
Route::middleware(['auth', 'role:doctor'])
```

**Vérifications dans le controller** :
```php
// Vérifier que le médecin existe
$doctor = Doctor::where('user_id', $user->id)->first();
if (!$doctor) {
    abort(403, 'Doctor profile not found');
}

// Vérifier que le RDV appartient au médecin
if ($appointment->doctor_id !== $doctor->id) {
    abort(403, 'You do not have access to this appointment');
}

// Vérifier que la consultation appartient au médecin
if ($consultation->doctor_id !== $doctor->id) {
    abort(403);
}
```

### 2. Validation des données

**Validation stricte** sur toutes les entrées utilisateur :

```php
$validated = $request->validate([
    'chief_complaint' => 'nullable|string',
    'symptoms' => 'nullable|string',
    'diagnosis' => 'required|string',  // Obligatoire pour terminer
    'treatment_plan' => 'nullable|string',
    'notes' => 'nullable|string',
    'prescriptions_notes' => 'nullable|string',
    'follow_up_notes' => 'nullable|string',
    'next_appointment_date' => 'nullable|date',
    'vital_signs' => 'nullable|array',
    'priority' => 'required|in:low,normal,high,urgent',
    'type' => 'required|in:general,prescription,appointment,certificate,urgent',
]);
```

### 3. Protection CSRF

Toutes les requêtes POST/PATCH/DELETE sont protégées par le token CSRF Laravel (automatique avec Inertia).

### 4. Sanitization

- Les données sont automatiquement échappées par Blade et Vue
- Les champs texte sont stockés en TEXT (pas d'exécution de code)
- Le JSON `vital_signs` est validé comme array avant stockage

### 5. Logs d'accès

**Recommandation** : Ajouter des logs pour tracer les accès aux données médicales (GDPR) :

```php
// Dans ConsultationController::start()
AccessLog::create([
    'user_id' => $user->id,
    'action' => 'view_consultation',
    'model' => 'Consultation',
    'model_id' => $consultation->id,
    'patient_id' => $patient->id,
    'ip_address' => $request->ip(),
]);
```

---

## Guide d'utilisation

### Pour les médecins

#### 1. Démarrer une consultation

1. Accéder à **Mes Rendez-vous** depuis le menu
2. Cliquer sur un rendez-vous confirmé/en attente
3. Cliquer sur le bouton **"Démarrer la consultation"**
4. La page de consultation s'ouvre avec les informations du patient

#### 2. Remplir les signes vitaux

1. Dans la section "Signes vitaux", remplir :
   - **Tension artérielle** : ex. `120/80`
   - **Température** : ex. `37.2` °C
   - **Fréquence cardiaque** : ex. `75` bpm
   - **Poids** : ex. `70.5` kg
   - **Taille** : ex. `175` cm

2. Les données sont sauvegardées automatiquement toutes les 30 secondes

#### 3. Prendre des notes

Remplir les champs suivants selon besoin :

- **Motif de consultation** : Raison de la visite
- **Symptômes** : Description détaillée des symptômes
- **Diagnostic** : ⚠️ Obligatoire pour terminer la consultation
- **Plan de traitement** : Traitement prescrit, recommandations
- **Notes privées** : Notes personnelles (non visibles au patient)
- **Notes prescriptions** : Médicaments à prescrire
- **Notes de suivi** : RDV de suivi, examens complémentaires
- **Prochain RDV suggéré** : Date suggérée

#### 4. Envoyer un message à la secrétaire

1. Dans la sidebar, cliquer sur un bouton d'action rapide :
   - 💊 **Prescription** : Demander la préparation d'une ordonnance
   - 📅 **Nouveau RDV** : Planifier un rendez-vous de suivi
   - 📄 **Certificat** : Demander la rédaction d'un certificat médical
   - 🚨 **Urgent** : Action urgente requise

2. Le panneau de message s'ouvre avec des champs pré-remplis
3. Sélectionner la secrétaire (optionnel, sinon envoyé à toutes)
4. Ajuster le type et la priorité si nécessaire
5. Compléter le message avec les détails
6. Cliquer sur **"Envoyer"**

#### 5. Sauvegarder manuellement

- Cliquer sur le bouton **"Sauvegarder"** en haut à droite
- Un indicateur "Sauvegardé à HH:MM" apparaît

#### 6. Terminer la consultation

1. S'assurer que le champ **"Diagnostic"** est rempli (obligatoire)
2. Cliquer sur le bouton **"Terminer"**
3. Confirmer dans la boîte de dialogue
4. La consultation est marquée comme terminée
5. Le rendez-vous passe automatiquement en statut "Complété"
6. Redirection vers le tableau de bord

### Pour les secrétaires (à développer)

Interface secrétaire recommandée :

1. **Page de réception des messages** : `/admin/internal-messages`
   - Liste des messages non lus
   - Filtres par priorité, type, médecin
   - Actions : Marquer comme lu, Traiter, Répondre

2. **Traitement des messages** :
   - **Prescription** : Créer l'ordonnance, marquer comme traité
   - **Rendez-vous** : Ouvrir le calendrier, créer le RDV
   - **Certificat** : Générer le certificat médical
   - **Urgent** : Notifier immédiatement, traiter en priorité

---

## Maintenance et évolution

### Évolutions recommandées

#### 1. Notifications en temps réel

**Utiliser Laravel Broadcasting + Pusher/Echo**

```php
// Event : NewInternalMessage
broadcast(new NewInternalMessage($message))->toOthers();

// Frontend (Vue)
Echo.private(`user.${userId}`)
    .listen('NewInternalMessage', (e) => {
        // Afficher notification toast
        toast.success(`Nouveau message: ${e.message.subject}`)
    })
```

#### 2. Templates de consultation

Créer des templates pré-remplis pour les consultations courantes :

```php
// Migration
Schema::create('consultation_templates', function (Blueprint $table) {
    $table->id();
    $table->foreignId('doctor_id')->constrained();
    $table->string('name');
    $table->text('chief_complaint_template')->nullable();
    $table->text('symptoms_template')->nullable();
    $table->text('diagnosis_template')->nullable();
    $table->text('treatment_plan_template')->nullable();
    $table->timestamps();
});

// Controller
public function applyTemplate(Consultation $consultation, Template $template)
{
    $consultation->update([
        'chief_complaint' => $template->chief_complaint_template,
        'symptoms' => $template->symptoms_template,
        // ...
    ]);
}
```

#### 3. Export PDF des consultations

```php
use Barryvdh\DomPDF\Facade\Pdf;

public function exportPdf(Consultation $consultation)
{
    $pdf = Pdf::loadView('pdfs.consultation', [
        'consultation' => $consultation->load(['patient', 'doctor', 'appointment']),
    ]);

    return $pdf->download("consultation-{$consultation->id}.pdf");
}
```

#### 4. Statistiques médecin

```php
// Durée moyenne des consultations
$avgDuration = Consultation::where('doctor_id', $doctor->id)
    ->where('status', 'completed')
    ->avg('duration_minutes');

// Consultations par type de diagnostic
$topDiagnoses = Consultation::where('doctor_id', $doctor->id)
    ->selectRaw('diagnosis, COUNT(*) as count')
    ->groupBy('diagnosis')
    ->orderByDesc('count')
    ->limit(10)
    ->get();
```

#### 5. Recherche full-text

```php
// Migration - ajouter index full-text
$table->fullText(['chief_complaint', 'symptoms', 'diagnosis', 'notes']);

// Controller - recherche
Consultation::whereFullText(['diagnosis', 'symptoms'], 'diabète')
    ->where('doctor_id', $doctor->id)
    ->get();
```

#### 6. Signatures numériques

Pour les consultations et ordonnances :

```php
// Migration
$table->text('signature_data')->nullable(); // JSON avec signature SVG
$table->timestamp('signed_at')->nullable();

// Frontend - utiliser une bibliothèque de signature
// Ex: vue-signature-pad
```

### Performance

#### Optimisations recommandées

1. **Eager Loading** : Déjà implémenté
   ```php
   $consultation->load(['patient.user', 'appointment.appointmentType', 'internalMessages']);
   ```

2. **Cache** : Mettre en cache l'historique patient
   ```php
   $patientHistory = Cache::remember(
       "patient.{$patient->id}.history",
       now()->addMinutes(10),
       fn() => $patient->load(['medicalRecords', 'prescriptions'])
   );
   ```

3. **Index de base de données** : Déjà présents
   ```sql
   INDEX idx_consultation_doctor_patient (doctor_id, patient_id, status);
   INDEX idx_message_to_read (to_user_id, read_at);
   INDEX idx_message_role_read (to_role, read_at);
   ```

4. **Pagination** : Pour l'historique
   ```php
   $consultations = Consultation::where('patient_id', $patient->id)
       ->paginate(20);
   ```

### Tests

#### Tests recommandés (Pest)

```php
// tests/Feature/ConsultationTest.php

it('allows doctor to start consultation for their appointment', function () {
    $doctor = Doctor::factory()->create();
    $appointment = Appointment::factory()->create(['doctor_id' => $doctor->id]);

    actingAs($doctor->user)
        ->get(route('doctor.consultations.start', $appointment))
        ->assertSuccessful()
        ->assertInertia(fn ($page) => $page
            ->component('Doctor/Consultation/InProgress')
            ->has('consultation')
            ->has('patient')
        );
});

it('prevents doctor from accessing other doctors consultation', function () {
    $doctor1 = Doctor::factory()->create();
    $doctor2 = Doctor::factory()->create();
    $appointment = Appointment::factory()->create(['doctor_id' => $doctor2->id]);

    actingAs($doctor1->user)
        ->get(route('doctor.consultations.start', $appointment))
        ->assertForbidden();
});

it('requires diagnosis to complete consultation', function () {
    $doctor = Doctor::factory()->create();
    $consultation = Consultation::factory()->create([
        'doctor_id' => $doctor->id,
        'status' => 'in_progress',
    ]);

    actingAs($doctor->user)
        ->post(route('doctor.consultations.complete', $consultation), [
            'symptoms' => 'Test symptoms',
            // pas de diagnostic
        ])
        ->assertSessionHasErrors('diagnosis');
});

it('creates internal message with correct context', function () {
    $doctor = Doctor::factory()->create();
    $consultation = Consultation::factory()->create(['doctor_id' => $doctor->id]);

    actingAs($doctor->user)
        ->post(route('doctor.consultations.send-message', $consultation), [
            'to_role' => 'secretary',
            'subject' => 'Test prescription',
            'message' => 'Prepare prescription',
            'priority' => 'normal',
            'type' => 'prescription',
        ])
        ->assertSuccessful();

    expect(InternalMessage::latest()->first())
        ->patient_id->toBe($consultation->patient_id)
        ->appointment_id->toBe($consultation->appointment_id)
        ->consultation_id->toBe($consultation->id)
        ->type->toBe('prescription');
});

it('auto-saves consultation data', function () {
    $doctor = Doctor::factory()->create();
    $consultation = Consultation::factory()->create(['doctor_id' => $doctor->id]);

    actingAs($doctor->user)
        ->patch(route('doctor.consultations.update', $consultation), [
            'chief_complaint' => 'Updated complaint',
            'symptoms' => 'Updated symptoms',
            'vital_signs' => [
                'blood_pressure' => '120/80',
                'temperature' => '37.0',
            ],
        ])
        ->assertSuccessful()
        ->assertJson(['success' => true]);

    expect($consultation->fresh())
        ->chief_complaint->toBe('Updated complaint')
        ->vital_signs->toBe([
            'blood_pressure' => '120/80',
            'temperature' => '37.0',
        ]);
});
```

### Monitoring

**Métriques à surveiller** :

1. **Durée moyenne des consultations** par médecin
2. **Nombre de consultations complétées** par jour/semaine/mois
3. **Taux de messages urgents** (à réduire si trop élevé)
4. **Temps de réponse** des secrétaires aux messages
5. **Taux d'utilisation** de l'auto-save vs sauvegarde manuelle

---

## Support et contact

Pour toute question ou problème :

1. **Documentation technique** : Ce fichier
2. **Code source** :
   - Backend : `app/Http/Controllers/Doctor/ConsultationController.php`
   - Frontend : `resources/js/pages/Doctor/Consultation/InProgress.vue`
3. **Base de données** : Migrations dans `database/migrations/`
4. **Tests** : À créer dans `tests/Feature/ConsultationTest.php`

---

## Changelog

### Version 1.0.0 (2025-10-20)

**Ajouté** :
- ✅ Table `consultations` avec tous les champs médicaux
- ✅ Table `internal_messages` pour messagerie interne
- ✅ Modèles `Consultation` et `InternalMessage` avec relations
- ✅ Controller `ConsultationController` avec 5 méthodes
- ✅ Routes de consultation dans `routes/doctor.php`
- ✅ Interface Vue.js `InProgress.vue` complète
- ✅ Auto-save toutes les 30 secondes
- ✅ Messagerie interne avec actions rapides
- ✅ Bouton "Démarrer consultation" dans page rendez-vous
- ✅ Support dark mode
- ✅ Validation stricte des données
- ✅ Contrôles d'accès sécurisés

**À venir (v1.1.0)** :
- Interface secrétaire pour réception des messages
- Notifications temps réel (Broadcasting)
- Templates de consultation
- Export PDF des consultations
- Recherche full-text dans l'historique

---

**Fin de la documentation**
