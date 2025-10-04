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

## 📜 Changelog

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
