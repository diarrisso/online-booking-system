# 📚 API Documentation - Online Booking System

Documentation complète de l'API REST pour le système de réservation en ligne.

## 🔐 Authentication

Toutes les routes API requièrent une authentification via Laravel Sanctum ou session.

```http
Authorization: Bearer {token}
```

## 📋 Base URL

```
Production: https://votre-domaine.com/api
Development: http://localhost:8000/api
```

---

## 📄 Documents API

### List Documents

Récupère la liste paginée des documents du patient.

```http
GET /api/documents
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| page | integer | No | Page number (default: 1) |
| search | string | No | Search in title/description |
| type | string | No | Filter by document type |

**Response:**

```json
{
  "success": true,
  "documents": {
    "current_page": 1,
    "data": [
      {
        "id": 1,
        "title": "Ordonnance Dr. Martin",
        "description": "Antibiotiques",
        "file_name": "ordonnance.pdf",
        "file_type": "prescription",
        "file_type_label": "Ordonnance",
        "file_size": 245678,
        "file_size_human": "240 KB",
        "document_date": "2025-01-15",
        "created_at": "2025-01-15T10:30:00.000000Z"
      }
    ],
    "total": 15,
    "per_page": 15
  },
  "file_types": {
    "prescription": "Ordonnance",
    "lab_result": "Résultats d'analyses",
    "scan": "Imagerie médicale",
    "invoice": "Facture",
    "insurance": "Document d'assurance",
    "consent_form": "Formulaire de consentement",
    "medical_history": "Historique médical",
    "other": "Autre"
  }
}
```

### Upload Document

Upload un nouveau document.

```http
POST /api/documents
Content-Type: multipart/form-data
```

**Body Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| file | file | Yes | File to upload (PDF, JPG, PNG, DOC, DOCX, max 10MB) |
| title | string | Yes | Document title |
| file_type | string | Yes | One of the file types |
| description | string | No | Document description |
| document_date | date | No | Date of the document |

**Response:**

```json
{
  "success": true,
  "message": "Document uploaded successfully",
  "document": {
    "id": 1,
    "title": "Ordonnance Dr. Martin",
    "file_name": "ordonnance.pdf",
    "file_path": "patient_documents/1/uuid.pdf",
    "file_type": "prescription",
    "mime_type": "application/pdf",
    "file_size": 245678,
    "document_date": "2025-01-15",
    "created_at": "2025-01-15T10:30:00.000000Z"
  }
}
```

### Download Document

Télécharge un document.

```http
GET /api/documents/{id}/download
```

**Response:**

Binary file stream with appropriate Content-Disposition header.

### Delete Document

Supprime un document (soft delete).

```http
DELETE /api/documents/{id}
```

**Response:**

```json
{
  "success": true,
  "message": "Document deleted successfully"
}
```

### Document Statistics

Récupère les statistiques des documents.

```http
GET /api/documents/statistics
```

**Response:**

```json
{
  "success": true,
  "statistics": {
    "total_documents": 15,
    "by_type": {
      "prescription": 5,
      "lab_result": 3,
      "scan": 2,
      "invoice": 5
    },
    "total_size": 5242880,
    "total_size_human": "5.00 MB"
  }
}
```

---

## 👨‍⚕️ Admin API

### Dashboard Statistics

Récupère les statistiques du dashboard admin.

```http
GET /admin/statistics
```

**Authorization:** Admin only

**Response:**

```json
{
  "success": true,
  "statistics": {
    "total_patients": 150,
    "new_patients_this_month": 12,
    "total_appointments": 450,
    "appointments_this_month": 45,
    "total_doctors": 8,
    "active_users": 142
  }
}
```

---

## 📅 Appointments API (Admin)

### List Appointments

```http
GET /admin/appointments
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| status | string | No | Filter by status |
| from_date | date | No | Start date |
| to_date | date | No | End date |
| search | string | No | Search patient name/email |

### Create Appointment

```http
POST /admin/appointments
```

**Body:**

```json
{
  "patient_id": 1,
  "appointment_type_id": 1,
  "appointment_date": "2025-01-20",
  "time_slot_id": 5,
  "insurance_id": 1,
  "note": "Patient complains of...",
  "status": "bestätigt"
}
```

### Update Appointment

```http
PUT /admin/appointments/{id}
```

### Update Appointment Status

```http
PATCH /admin/appointments/{id}/status
```

**Body:**

```json
{
  "status": "bestätigt"
}
```

**Available Statuses:**
- `ausstehend` - Pending
- `bestätigt` - Confirmed
- `abgeschlossen` - Completed
- `cancelled` - Cancelled

### Delete Appointment

```http
DELETE /admin/appointments/{id}
```

---

## ⚙️ Configuration

### Environment Variables

```env
# Email Configuration
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-clinic.com
MAIL_FROM_NAME="${APP_NAME}"

# Queue Configuration (for async emails)
QUEUE_CONNECTION=database

# File Storage
FILESYSTEM_DISK=private
```

---

## 🔔 Notifications & Reminders

### Automatic Email Reminders

Le système envoie automatiquement des rappels par email:

- **J-1 (09:00)**: Rappel pour rendez-vous du lendemain
- **J (08:00)**: Rappel pour rendez-vous du jour

### Manual Trigger

Vous pouvez déclencher manuellement les rappels:

```bash
# Rappels pour demain
php artisan appointments:send-reminders --days=1

# Rappels pour aujourd'hui
php artisan appointments:send-reminders --days=0

# Rappels pour dans 3 jours
php artisan appointments:send-reminders --days=3
```

---

## 📊 Response Codes

| Code | Description |
|------|-------------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

---

## 🔧 Error Handling

Toutes les erreurs suivent ce format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Validation error message"]
  }
}
```

---

## 🚀 Rate Limiting

- **API Routes**: 60 requests/minute per IP
- **Admin Routes**: 120 requests/minute per user

---

## 📝 Examples

### cURL Examples

**Upload Document:**

```bash
curl -X POST https://your-domain.com/api/documents \
  -H "Authorization: Bearer {token}" \
  -F "file=@/path/to/document.pdf" \
  -F "title=Mon ordonnance" \
  -F "file_type=prescription" \
  -F "description=Antibiotiques janvier 2025"
```

**Get Documents:**

```bash
curl -X GET "https://your-domain.com/api/documents?type=prescription&page=1" \
  -H "Authorization: Bearer {token}"
```

**Download Document:**

```bash
curl -X GET https://your-domain.com/api/documents/1/download \
  -H "Authorization: Bearer {token}" \
  -o document.pdf
```

### JavaScript Examples

**Upload with Axios:**

```javascript
const formData = new FormData();
formData.append('file', fileInput.files[0]);
formData.append('title', 'Mon document');
formData.append('file_type', 'prescription');

const response = await axios.post('/api/documents', formData, {
  headers: {
    'Content-Type': 'multipart/form-data'
  }
});
```

**Fetch Documents:**

```javascript
const response = await axios.get('/api/documents', {
  params: {
    type: 'prescription',
    page: 1
  }
});

const documents = response.data.documents.data;
```

---

## 🔒 Security Best Practices

1. **HTTPS Only**: Always use HTTPS in production
2. **Token Storage**: Store API tokens securely (HttpOnly cookies preferred)
3. **CORS**: Configure appropriate CORS policies
4. **Rate Limiting**: Respect rate limits
5. **File Upload**: Validate file types and sizes client-side AND server-side
6. **XSS Protection**: Sanitize all user inputs
7. **CSRF Protection**: Include CSRF tokens for session-based auth

---

## 📞 Support

Pour toute question ou problème:

- 📧 Email: support@your-clinic.com
- 📚 Documentation: https://docs.your-clinic.com
- 🐛 Issues: https://github.com/your-repo/issues

---

---

## 📱 API Mobile (Patients uniquement)

### Base URL Mobile
```
Production: https://votre-domaine.com/api/mobile/v1
Development: http://localhost:8000/api/mobile/v1
```

### 🔐 Authentication Mobile (Sanctum)

Toutes les routes mobiles utilisent Laravel Sanctum pour l'authentification par token.

#### Register (Inscription)

```http
POST /api/mobile/v1/register
```

**Body:**

```json
{
  "name": "Jean Dupont",
  "email": "jean.dupont@example.com",
  "password": "Password123!",
  "password_confirmation": "Password123!",
  "phone": "0612345678",
  "date_of_birth": "1990-05-15"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Inscription réussie",
  "user": {
    "id": 1,
    "name": "Jean Dupont",
    "email": "jean.dupont@example.com"
  },
  "token": "1|abc123..."
}
```

#### Login (Connexion)

```http
POST /api/mobile/v1/login
```

**Body:**

```json
{
  "email": "jean.dupont@example.com",
  "password": "Password123!"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Connexion réussie",
  "user": {
    "id": 1,
    "name": "Jean Dupont",
    "email": "jean.dupont@example.com",
    "roles": ["patient"]
  },
  "token": "1|abc123..."
}
```

**Erreurs:**
- 401: Identifiants invalides
- 403: Compte non autorisé (non-patient)

#### Logout (Déconnexion)

```http
POST /api/mobile/v1/logout
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "message": "Déconnexion réussie"
}
```

#### Get Current User (Profil)

```http
GET /api/mobile/v1/me
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "user": {
    "id": 1,
    "name": "Jean Dupont",
    "email": "jean.dupont@example.com",
    "patient": {
      "id": 1,
      "phone": "0612345678",
      "address": "123 Rue de Paris",
      "date_of_birth": "1990-05-15",
      "blood_type": "A+",
      "allergies": "Pénicilline"
    }
  }
}
```

#### Refresh Token

```http
POST /api/mobile/v1/refresh-token
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "token": "2|xyz789...",
  "user": { ... }
}
```

---

### 📅 Appointments (Rendez-vous)

#### List Appointments

```http
GET /api/mobile/v1/appointments
Authorization: Bearer {token}
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| status | string | No | Filter by status (scheduled, confirmed, completed, cancelled) |
| from_date | date | No | Start date (YYYY-MM-DD) |
| to_date | date | No | End date (YYYY-MM-DD) |

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "appointment_date": "2025-10-15",
      "appointment_time": "09:00:00",
      "status": "scheduled",
      "reason": "Consultation de suivi",
      "doctor": {
        "id": 1,
        "name": "Dr. Martin",
        "specialization": "Médecine générale"
      },
      "appointment_type": {
        "id": 1,
        "name": "Consultation",
        "duration": 30,
        "price": 50.00
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 15
  }
}
```

#### Create Appointment

```http
POST /api/mobile/v1/appointments
Authorization: Bearer {token}
```

**Body:**

```json
{
  "doctor_id": 1,
  "appointment_type_id": 1,
  "time_slot_id": 5,
  "appointment_date": "2025-10-20",
  "reason": "Douleur abdominale"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Rendez-vous créé avec succès",
  "data": {
    "id": 1,
    "appointment_date": "2025-10-20",
    "status": "scheduled",
    "reason": "Douleur abdominale"
  }
}
```

#### View Appointment Details

```http
GET /api/mobile/v1/appointments/{id}
Authorization: Bearer {token}
```

#### Cancel Appointment

```http
POST /api/mobile/v1/appointments/{id}/cancel
Authorization: Bearer {token}
```

**Business Rule:** Les rendez-vous ne peuvent être annulés que 24h à l'avance.

**Response:**

```json
{
  "success": true,
  "message": "Rendez-vous annulé avec succès"
}
```

**Erreurs:**
- 422: Impossible d'annuler un rendez-vous dans moins de 24h
- 404: Rendez-vous introuvable
- 403: Non autorisé (pas votre rendez-vous)

#### Available Time Slots

```http
GET /api/mobile/v1/appointments/available-slots
Authorization: Bearer {token}
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| date | date | Yes | Date (YYYY-MM-DD) |
| doctor_id | integer | Yes | Doctor ID |

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "start_time": "09:00:00",
      "end_time": "09:30:00",
      "available": true
    },
    {
      "id": 2,
      "start_time": "09:30:00",
      "end_time": "10:00:00",
      "available": false
    }
  ]
}
```

#### List Doctors

```http
GET /api/mobile/v1/appointments/doctors
Authorization: Bearer {token}
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| specialization | string | No | Filter by specialization |

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Dr. Jean Martin",
      "specialization": "Médecine générale",
      "phone": "0123456789",
      "email": "dr.martin@cabinet.com"
    }
  ]
}
```

---

### 📄 Documents Mobile

#### List All Documents

```http
GET /api/mobile/v1/documents
Authorization: Bearer {token}
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| type | string | No | Document type (prescription, certificate, invoice) |
| from_date | date | No | Start date |
| to_date | date | No | End date |

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Ordonnance Dr. Martin",
      "type": "prescription",
      "date": "2025-10-10",
      "size": "245 KB",
      "download_url": "/api/mobile/v1/documents/1/download"
    }
  ]
}
```

#### Download Document

```http
GET /api/mobile/v1/documents/{id}/download
Authorization: Bearer {token}
```

**Response:** Binary file stream (PDF)

#### List Prescriptions

```http
GET /api/mobile/v1/prescriptions
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "prescription_number": "ORD-2025-001",
      "doctor": "Dr. Martin",
      "prescribed_date": "2025-10-10",
      "medications": [
        {
          "name": "Amoxicilline",
          "dosage": "500mg",
          "duration": "7 jours"
        }
      ]
    }
  ]
}
```

#### Download Prescription PDF

```http
GET /api/mobile/v1/prescriptions/{id}/download
Authorization: Bearer {token}
```

#### List Certificates

```http
GET /api/mobile/v1/certificates
Authorization: Bearer {token}
```

#### Download Certificate PDF

```http
GET /api/mobile/v1/certificates/{id}/download
Authorization: Bearer {token}
```

#### List Invoices

```http
GET /api/mobile/v1/invoices
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "invoice_number": "INV-2025-001",
      "total": 150.00,
      "paid_amount": 150.00,
      "balance": 0,
      "payment_status": "paid",
      "issue_date": "2025-10-10"
    }
  ]
}
```

#### Download Invoice PDF

```http
GET /api/mobile/v1/invoices/{id}/download
Authorization: Bearer {token}
```

#### Document Statistics

```http
GET /api/mobile/v1/documents/statistics
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "statistics": {
    "total_documents": 25,
    "prescriptions": 8,
    "certificates": 5,
    "invoices": 12
  }
}
```

---

### 👤 Profile Management

#### View Profile

```http
GET /api/mobile/v1/profile
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "data": {
    "id": 1,
    "user_id": 1,
    "name": "Jean Dupont",
    "email": "jean.dupont@example.com",
    "phone": "0612345678",
    "address": "123 Rue de Paris",
    "date_of_birth": "1990-05-15",
    "blood_type": "A+",
    "allergies": "Pénicilline"
  }
}
```

#### Update Profile

```http
PUT /api/mobile/v1/profile
Authorization: Bearer {token}
```

**Body:**

```json
{
  "phone": "0698765432",
  "address": "456 Avenue des Champs",
  "emergency_contact": "Marie Dupont - 0611223344"
}
```

#### Change Password

```http
POST /api/mobile/v1/profile/password
Authorization: Bearer {token}
```

**Body:**

```json
{
  "current_password": "OldPassword123!",
  "password": "NewPassword123!",
  "password_confirmation": "NewPassword123!"
}
```

**Note:** Cette action révoque tous les autres tokens de l'utilisateur pour sécurité.

#### Medical History

```http
GET /api/mobile/v1/profile/medical-history
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "data": {
    "allergies": "Pénicilline, Arachides",
    "blood_type": "A+",
    "chronic_conditions": "Diabète type 2",
    "current_medications": "Metformine 500mg",
    "past_surgeries": "Appendicectomie (2015)",
    "family_history": "Hypertension (père)"
  }
}
```

#### Notification Preferences

```http
GET /api/mobile/v1/profile/notification-preferences
Authorization: Bearer {token}
```

**Response:**

```json
{
  "success": true,
  "preferences": {
    "email_reminders": true,
    "sms_reminders": true,
    "push_notifications": true,
    "marketing_emails": false,
    "appointment_reminders_hours": 24
  }
}
```

#### Update Notification Preferences

```http
POST /api/mobile/v1/profile/notification-preferences
Authorization: Bearer {token}
```

**Body:**

```json
{
  "email_reminders": true,
  "sms_reminders": false,
  "push_notifications": true,
  "appointment_reminders_hours": 48
}
```

#### Delete Account (RGPD)

```http
DELETE /api/mobile/v1/profile
Authorization: Bearer {token}
```

**Body:**

```json
{
  "password": "CurrentPassword123!",
  "confirmation": "Je confirme la suppression"
}
```

**Response:**

```json
{
  "success": true,
  "message": "Votre compte a été supprimé définitivement"
}
```

---

## 💰 Accounting Export API (Admin uniquement)

### Export Invoices to CSV

```http
POST /admin/accounting/export-invoices
Authorization: Admin only
```

**Body:**

```json
{
  "from_date": "2025-01-01",
  "to_date": "2025-12-31",
  "payment_status": "paid"
}
```

**Response:** CSV file stream

**CSV Format:**

```csv
Invoice Number,Patient,Doctor,Issue Date,Total,Paid,Balance,Status
INV-2025-001,Jean Dupont,Dr. Martin,2025-10-10,150.00,150.00,0.00,paid
```

### Export Payments to CSV

```http
POST /admin/accounting/export-payments
Authorization: Admin only
```

**Body:**

```json
{
  "from_date": "2025-01-01",
  "to_date": "2025-12-31",
  "payment_method": "cash"
}
```

**Response:** CSV file stream

**CSV Format:**

```csv
Payment Ref,Invoice,Patient,Amount,Method,Date,Status
PAY-2025-001,INV-2025-001,Jean Dupont,150.00,cash,2025-10-10,completed
```

### Journal Entries (Écritures comptables)

```http
POST /admin/accounting/journal-entries
Authorization: Admin only
```

**Body:**

```json
{
  "from_date": "2025-01-01",
  "to_date": "2025-01-31"
}
```

**Response:**

```json
{
  "success": true,
  "entries": [
    {
      "date": "2025-01-15",
      "invoice_number": "INV-2025-001",
      "patient_name": "Jean Dupont",
      "debit_account": "411000",
      "debit_label": "Clients",
      "debit_amount": 150.00,
      "credit_account": "706000",
      "credit_label": "Prestations de services",
      "credit_amount": 150.00
    },
    {
      "date": "2025-01-15",
      "payment_reference": "PAY-2025-001",
      "patient_name": "Jean Dupont",
      "debit_account": "530000",
      "debit_label": "Caisse",
      "debit_amount": 150.00,
      "credit_account": "411000",
      "credit_label": "Clients",
      "credit_amount": 150.00
    }
  ]
}
```

**Plan comptable français:**
- **411000**: Clients (Comptes clients)
- **706000**: Prestations de services (Revenus)
- **530000**: Caisse (Paiements espèces)
- **512000**: Banque (Paiements CB/virement)
- **511000**: Chèques à encaisser

### Bank Reconciliation

```http
GET /admin/accounting/reconciliation
Authorization: Admin only
```

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| from_date | date | Yes | Start date |
| to_date | date | Yes | End date |

**Response:**

```json
{
  "success": true,
  "reconciliation": {
    "period": {
      "from": "2025-01-01",
      "to": "2025-01-31"
    },
    "summary": {
      "total_invoiced": 15000.00,
      "total_paid": 14500.00,
      "outstanding": 500.00
    },
    "by_method": {
      "cash": 5000.00,
      "credit_card": 6500.00,
      "bank_transfer": 2500.00,
      "check": 500.00
    },
    "pending_checks": [
      {
        "payment_reference": "PAY-2025-050",
        "patient": "Marie Dubois",
        "amount": 100.00,
        "payment_date": "2025-01-28"
      }
    ]
  }
}
```

---

## 📜 Changelog

### Version 1.0.0 (2025-10-05)
- ✅ **API Mobile complète** - Authentification Sanctum, rendez-vous, documents, profil
- ✅ **Export comptable** - CSV, écritures comptables, rapprochement bancaire (plan comptable français)
- ✅ **Tests automatisés** - 28 tests (Auth, Appointments, Payments, Inventory) avec Pest PHP
- ✅ **Pages Vue.js complètes** - 14 pages (Inventory, Suppliers, Payments, Notifications)
- ✅ **Documentation API** - Documentation complète de tous les endpoints

### Version 0.3.0 (2025-01-04)
- ✅ Added document management system
- ✅ Added admin panel APIs
- ✅ Added automatic appointment reminders
- ✅ Improved error handling and logging

### Version 0.2.0 (2025-01-04)
- ✅ Fixed critical bugs in appointment booking
- ✅ Added MCP integration
- ✅ Improved documentation

### Version 0.1.0 (Initial)
- ✅ Basic appointment booking
- ✅ Patient management
- ✅ Email notifications

---

Généré avec ❤️ pour les professionnels de santé
