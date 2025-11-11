# 🎯 TODO PRIORITAIRES - À FAIRE DEMAIN

**Date:** 11 Novembre 2025
**Focus:** Portail Partenaires Externes (Laboratoires) - Système complet

---

## 🔴 PRIORITÉ 1: AUTHENTIFICATION PARTENAIRES (2-3h)

### A. Créer ExternalPartnerAuthController

**Fichier:** `app/Http/Controllers/External/AuthController.php`

**Actions à implémenter:**
- [ ] `showLoginForm()` - Afficher formulaire login partenaires
- [ ] `login()` - Authentification avec email/password
- [ ] `logout()` - Déconnexion sécurisée
- [ ] `showForgotPasswordForm()` - Formulaire mot de passe oublié
- [ ] `sendResetLink()` - Envoi lien de réinitialisation

**Validation Rules:**
```php
public function loginRules(): array
{
    return [
        'email' => 'required|email|exists:external_partners,email',
        'password' => 'required|string|min:8',
        'remember' => 'nullable|boolean',
    ];
}

// Vérifier statut partenaire actif
public function login(Request $request)
{
    $credentials = $request->validate($this->loginRules());

    $partner = ExternalPartner::where('email', $credentials['email'])->first();

    if (!$partner->is_active) {
        throw ValidationException::withMessages([
            'email' => 'Votre compte partenaire est désactivé. Contactez l\'administration.'
        ]);
    }

    if (Auth::guard('partner')->attempt($credentials, $credentials['remember'] ?? false)) {
        // Log connexion pour audit RGPD
        ActivityLog::create([
            'partner_id' => $partner->id,
            'action' => 'login',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('partner.dashboard');
    }

    throw ValidationException::withMessages([
        'email' => 'Identifiants incorrects.'
    ]);
}
```

### B. Créer Guard personnalisé pour partenaires

**Fichier:** `config/auth.php`

**Ajouter guard:**
```php
'guards' => [
    'web' => [...],
    'partner' => [
        'driver' => 'session',
        'provider' => 'partners',
    ],
],

'providers' => [
    'users' => [...],
    'partners' => [
        'driver' => 'eloquent',
        'model' => App\Models\ExternalPartner::class,
    ],
],
```

### C. Créer Middleware CheckPartnerAuth

**Fichier:** `app/Http/Middleware/CheckPartnerAuth.php`

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPartnerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::guard('partner')->check()) {
            return redirect()->route('partner.login')
                ->with('error', 'Veuillez vous connecter pour accéder à cette page.');
        }

        // Vérifier statut actif
        $partner = Auth::guard('partner')->user();
        if (!$partner->is_active) {
            Auth::guard('partner')->logout();
            return redirect()->route('partner.login')
                ->with('error', 'Votre compte a été désactivé.');
        }

        return $next($request);
    }
}
```

**Enregistrer dans:** `bootstrap/app.php`
```php
$middleware->alias([
    'partner.auth' => CheckPartnerAuth::class,
]);
```

### D. Créer routes partenaires

**Fichier:** `routes/partner.php` (nouveau fichier)

```php
<?php

use App\Http\Controllers\External\AuthController;
use App\Http\Controllers\External\DashboardController;
use App\Http\Controllers\External\ResultUploadController;
use Illuminate\Support\Facades\Route;

// Routes publiques (non authentifiées)
Route::prefix('partner')->name('partner.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
});

// Routes protégées (authentification requise)
Route::prefix('partner')->name('partner.')->middleware(['partner.auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('results')->name('results.')->group(function () {
        Route::get('/', [ResultUploadController::class, 'index'])->name('index');
        Route::get('/create', [ResultUploadController::class, 'create'])->name('create');
        Route::post('/', [ResultUploadController::class, 'store'])->name('store');
        Route::get('/{result}', [ResultUploadController::class, 'show'])->name('show');
    });
});
```

**Enregistrer dans:** `bootstrap/app.php`
```php
->withRouting(
    web: __DIR__.'/../routes/web.php',
    api: __DIR__.'/../routes/api.php',
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
    then: function () {
        Route::middleware('web')
            ->group(base_path('routes/admin.php'));
        Route::middleware('web')
            ->group(base_path('routes/doctor.php'));
        Route::middleware('web')
            ->group(base_path('routes/patient.php'));
        Route::middleware('web')
            ->group(base_path('routes/partner.php')); // AJOUTER CETTE LIGNE
    },
)
```

---

## 🔴 PRIORITÉ 2: DASHBOARD PARTENAIRES (2h)

### A. Créer DashboardController

**Fichier:** `app/Http/Controllers/External/DashboardController.php`

```php
<?php

namespace App\Http\Controllers\External;

use App\Http\Controllers\Controller;
use App\Models\LabResult;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $partner = Auth::guard('partner')->user();

        // Statistiques du partenaire
        $stats = [
            'total_results_sent' => LabResult::where('partner_id', $partner->id)->count(),
            'pending_requests' => LabResult::where('partner_id', $partner->id)
                ->where('status', 'pending')
                ->count(),
            'results_this_month' => LabResult::where('partner_id', $partner->id)
                ->whereMonth('created_at', now()->month)
                ->count(),
            'results_this_week' => LabResult::where('partner_id', $partner->id)
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->count(),
        ];

        // Résultats récents
        $recentResults = LabResult::with(['patient.user', 'doctor.user'])
            ->where('partner_id', $partner->id)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Demandes en attente
        $pendingRequests = LabResult::with(['patient.user', 'doctor.user'])
            ->where('partner_id', $partner->id)
            ->where('status', 'pending')
            ->orderBy('requested_at', 'asc')
            ->get();

        return Inertia::render('External/Dashboard', [
            'partner' => $partner,
            'stats' => $stats,
            'recentResults' => $recentResults,
            'pendingRequests' => $pendingRequests,
        ]);
    }
}
```

### B. Créer Vue Dashboard Partenaire

**Fichier:** `resources/js/pages/External/Dashboard.vue`

**Sections:**
1. **Statistiques (Cards)**
   - Résultats envoyés (total)
   - Demandes en attente
   - Résultats ce mois
   - Résultats cette semaine

2. **Demandes d'analyses en attente**
   - Table: Patient, Médecin, Type d'analyse, Date demande, Actions
   - Action: "Uploader résultat"

3. **Résultats récents**
   - Liste: Patient, Type, Date upload, Statut
   - Badge statut: En attente / Validé / Rejeté

4. **Actions rapides**
   - Bouton: "Nouveau résultat"
   - Bouton: "Voir historique"

---

## 🔴 PRIORITÉ 3: UPLOAD RÉSULTATS (3-4h)

### A. Créer ResultUploadController

**Fichier:** `app/Http/Controllers/External/ResultUploadController.php`

**Actions:**
```php
<?php

namespace App\Http\Controllers\External;

use App\Http\Controllers\Controller;
use App\Http\Requests\LabResultRequest;
use App\Models\LabResult;
use App\Models\Patient;
use App\Models\Doctor;
use App\Notifications\LabResultAvailableNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ResultUploadController extends Controller
{
    public function index(Request $request)
    {
        $partner = Auth::guard('partner')->user();

        $query = LabResult::with(['patient.user', 'doctor.user'])
            ->where('partner_id', $partner->id);

        // Filtres
        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->whereHas('patient.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $results = $query->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('External/Results/Index', [
            'results' => $results,
            'filters' => $request->only(['status', 'search']),
        ]);
    }

    public function create()
    {
        $partner = Auth::guard('partner')->user();

        // Liste des patients (recherche AJAX recommandée)
        $patients = Patient::with('user')->get();

        // Liste des médecins
        $doctors = Doctor::with('user')->get();

        return Inertia::render('External/Results/Create', [
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function store(LabResultRequest $request)
    {
        $partner = Auth::guard('partner')->user();

        // Upload fichier PDF
        $path = $request->file('result_file')->store('lab-results', 'private');

        // Créer résultat
        $result = LabResult::create([
            'partner_id' => $partner->id,
            'patient_id' => $request->patient_id,
            'doctor_id' => $request->doctor_id,
            'test_type' => $request->test_type,
            'result_date' => $request->result_date,
            'file_path' => $path,
            'file_name' => $request->file('result_file')->getClientOriginalName(),
            'notes' => $request->notes,
            'status' => 'pending', // En attente validation médecin
        ]);

        // Notifier le médecin
        $doctor = Doctor::find($request->doctor_id);
        $doctor->user->notify(new LabResultAvailableNotification($result));

        // Log RGPD
        ActivityLog::create([
            'partner_id' => $partner->id,
            'action' => 'upload_result',
            'description' => "Upload résultat pour patient ID: {$request->patient_id}",
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('partner.results.index')
            ->with('success', 'Résultat uploadé avec succès. Le médecin sera notifié.');
    }

    public function show(LabResult $result)
    {
        $partner = Auth::guard('partner')->user();

        // Vérifier autorisation
        if ($result->partner_id !== $partner->id) {
            abort(403, 'Non autorisé');
        }

        $result->load(['patient.user', 'doctor.user']);

        return Inertia::render('External/Results/Show', [
            'result' => $result,
        ]);
    }
}
```

### B. Créer LabResultRequest

**Fichier:** `app/Http/Requests/LabResultRequest.php`

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LabResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'test_type' => 'required|string|max:255',
            'result_date' => 'required|date|before_or_equal:today',
            'result_file' => 'required|file|mimes:pdf|max:10240', // 10MB max
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Veuillez sélectionner un patient',
            'patient_id.exists' => 'Patient invalide',
            'doctor_id.required' => 'Veuillez sélectionner un médecin',
            'doctor_id.exists' => 'Médecin invalide',
            'test_type.required' => 'Le type d\'analyse est requis',
            'result_date.required' => 'La date du résultat est requise',
            'result_date.before_or_equal' => 'La date ne peut pas être dans le futur',
            'result_file.required' => 'Veuillez uploader un fichier PDF',
            'result_file.mimes' => 'Le fichier doit être au format PDF',
            'result_file.max' => 'Le fichier ne doit pas dépasser 10 MB',
        ];
    }
}
```

### C. Créer Vue Upload Résultat

**Fichier:** `resources/js/pages/External/Results/Create.vue`

**Formulaire:**
1. **Sélection Patient** (Autocomplete/Select2)
   - Recherche par nom
   - Afficher: Nom, Date naissance, N° dossier

2. **Sélection Médecin** (Select)
   - Liste déroulante
   - Afficher: Dr. Nom + Spécialité

3. **Type d'analyse** (Select)
   - Biologie (Hématologie, Biochimie, etc.)
   - Imagerie (Radio, Scanner, IRM, Écho)
   - Anatomopathologie
   - Microbiologie
   - Autre (champ texte)

4. **Date du résultat** (Date picker)
   - Maximum: aujourd'hui
   - Format: JJ/MM/AAAA

5. **Upload fichier PDF**
   - Drag & drop zone
   - Validation: PDF uniquement, max 10MB
   - Prévisualisation nom fichier

6. **Notes/Observations** (Textarea)
   - Optionnel
   - Max 1000 caractères

**Validation côté frontend:**
```typescript
const form = useForm({
    patient_id: null,
    doctor_id: null,
    test_type: '',
    result_date: null,
    result_file: null,
    notes: '',
});

const testTypes = [
    { value: 'hematologie', label: 'Hématologie' },
    { value: 'biochimie', label: 'Biochimie' },
    { value: 'radiologie', label: 'Radiologie' },
    { value: 'scanner', label: 'Scanner' },
    { value: 'irm', label: 'IRM' },
    { value: 'echographie', label: 'Échographie' },
    { value: 'anatomopathologie', label: 'Anatomopathologie' },
    { value: 'microbiologie', label: 'Microbiologie' },
    { value: 'autre', label: 'Autre' },
];
```

---

## 🔴 PRIORITÉ 4: NOTIFICATIONS & SÉCURITÉ (2h)

### A. Créer LabResultAvailableNotification

**Fichier:** `app/Notifications/LabResultAvailableNotification.php`

```php
<?php

namespace App\Notifications;

use App\Models\LabResult;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LabResultAvailableNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        private LabResult $result
    ) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $partner = $this->result->partner;
        $patient = $this->result->patient;

        return (new MailMessage)
            ->subject('Nouveau résultat d\'analyse disponible')
            ->greeting('Bonjour Dr. ' . $notifiable->name)
            ->line('Un nouveau résultat d\'analyse est disponible pour votre patient.')
            ->line('**Patient:** ' . $patient->user->name)
            ->line('**Type d\'analyse:** ' . $this->result->test_type)
            ->line('**Date du résultat:** ' . $this->result->result_date->format('d/m/Y'))
            ->line('**Laboratoire:** ' . $partner->name)
            ->action('Voir le résultat', route('admin.lab-results.show', $this->result))
            ->line('Merci de consulter le résultat dès que possible.');
    }

    public function toArray($notifiable): array
    {
        return [
            'result_id' => $this->result->id,
            'patient_id' => $this->result->patient_id,
            'test_type' => $this->result->test_type,
            'partner_name' => $this->result->partner->name,
        ];
    }
}
```

### B. Créer LabResultPolicy

**Fichier:** `app/Policies/LabResultPolicy.php`

```php
<?php

namespace App\Policies;

use App\Models\User;
use App\Models\ExternalPartner;
use App\Models\LabResult;

class LabResultPolicy
{
    public function view(User $user, LabResult $result): bool
    {
        // Médecin peut voir ses résultats
        if ($user->doctor && $result->doctor_id === $user->doctor->id) {
            return true;
        }

        // Admin peut tout voir
        return $user->hasPermission('view-lab-results');
    }

    public function viewAsPartner(ExternalPartner $partner, LabResult $result): bool
    {
        // Partenaire peut voir uniquement ses propres uploads
        return $result->partner_id === $partner->id;
    }

    public function update(User $user, LabResult $result): bool
    {
        // Seul le médecin concerné peut valider/rejeter
        if ($user->doctor && $result->doctor_id === $user->doctor->id) {
            return true;
        }

        return $user->hasPermission('edit-lab-results');
    }
}
```

### C. Logs RGPD pour accès partenaires

**Migration:** Ajouter champs dans `activity_logs`

```php
Schema::table('activity_logs', function (Blueprint $table) {
    $table->foreignId('partner_id')->nullable()->constrained('external_partners')->nullOnDelete();
});
```

**Middleware automatique de logging:**

```php
class LogPartnerActivity
{
    public function handle(Request $request, Closure $next)
    {
        $partner = Auth::guard('partner')->user();

        if ($partner) {
            ActivityLog::create([
                'partner_id' => $partner->id,
                'action' => $request->route()->getName(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return $next($request);
    }
}
```

---

## 🟡 PRIORITÉ 5: INTERFACE ADMIN GESTION PARTENAIRES (2h)

### A. Créer AdminPartnerController

**Fichier:** `app/Http/Controllers/Admin/ExternalPartnerController.php`

**Actions:**
- [ ] `index()` - Liste partenaires
- [ ] `create()` - Formulaire création
- [ ] `store()` - Enregistrement partenaire
- [ ] `edit()` - Édition
- [ ] `update()` - Mise à jour
- [ ] `toggleStatus()` - Activer/Désactiver
- [ ] `destroy()` - Suppression (soft delete)

### B. Créer Vue Admin/Partners/Index.vue

**Fonctionnalités:**
- Liste partenaires avec filtres (type, statut)
- Colonnes: Nom, Type, Email, Téléphone, Statut, Date création, Actions
- Actions: Activer/Désactiver, Éditer, Voir stats, Supprimer

---

## 📊 RÉCAPITULATIF DES TÂCHES

### Aujourd'hui terminé ✅
- [x] CSP Vite port fix (port 5173)
- [x] Missing `is_available` column fix
- [x] Missing `specialization_id` column added
- [x] Database migrations successful
- [x] TODO.md updated with Partner Portal

### Demain (11 Nov) 🎯

#### 1. **Matin (3h):**
- [ ] ExternalPartnerAuthController (login/logout)
- [ ] Guard 'partner' dans config/auth.php
- [ ] Middleware CheckPartnerAuth
- [ ] Routes partner.php
- [ ] Layout External/Layout.vue

#### 2. **Après-midi (4h):**
- [ ] DashboardController (stats partenaire)
- [ ] ResultUploadController (CRUD résultats)
- [ ] LabResultRequest (validation)
- [ ] Vues External/ (Dashboard, Results/Create, Results/Index)
- [ ] Upload fichier avec validation PDF

#### 3. **Fin de journée (2h):**
- [ ] LabResultAvailableNotification (email médecin)
- [ ] LabResultPolicy (autorisations)
- [ ] Logs RGPD activité partenaires
- [ ] Tests complets du flow
- [ ] Documentation

### Estimation totale: **9 heures**

---

## 🔍 POINTS DE VÉRIFICATION

Avant de commencer:
- [ ] Vérifier si `ExternalPartner` model existe
- [ ] Vérifier si `LabResult` model existe
- [ ] Vérifier migrations `external_partners` et `lab_results`
- [ ] Vérifier table `activity_logs` supporte partner_id

Pendant le développement:
- [ ] Tester authentification partenaire
- [ ] Tester upload PDF
- [ ] Tester notifications médecins
- [ ] Tester restrictions d'accès
- [ ] Formater le code avec Pint après chaque fichier
- [ ] Committer régulièrement (toutes les 2h)

Fin de journée:
- [ ] Tests complets du flow partenaire
- [ ] Vérifier logs RGPD
- [ ] Mise à jour TODO.md
- [ ] Commit final avec message descriptif

---

## 🔐 SÉCURITÉ & RGPD

### Points critiques:
1. **Authentification**
   - Guard dédié 'partner' séparé de 'web'
   - Sessions isolées
   - Rate limiting sur login

2. **Autorisations**
   - Partenaire voit uniquement ses propres données
   - Pas d'accès aux données autres partenaires
   - Policy stricte sur LabResult

3. **Logs RGPD**
   - Chaque action partenaire loggée
   - IP address + User agent
   - Audit trail complet

4. **Upload sécurisé**
   - Validation stricte: PDF uniquement
   - Scan antivirus (ClamAV recommandé)
   - Stockage private (pas public)
   - Chiffrement fichiers sensibles

5. **Notifications**
   - Queue pour performance
   - Ne pas exposer données sensibles dans emails
   - Lien sécurisé vers résultat

---

**Prêt à démarrer demain! 🚀**
**Focus: Portail Partenaires Externes complet et fonctionnel**
