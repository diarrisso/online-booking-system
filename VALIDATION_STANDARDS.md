# Validation Standards

**Project**: Medical Practice Management System
**Last Updated**: 2025-10-23
**Status**: Active

---

## Overview

This document defines the validation standards and best practices for the medical practice management system. All developers must follow these standards to ensure consistency, security, and maintainability.

## Core Principles

### 1. Always Use FormRequest Classes

**Rule**: NEVER use inline validation in controllers. ALWAYS create dedicated FormRequest classes.

**Why**:
- Separates validation logic from business logic
- Enables reusability
- Provides centralized authorization checks
- Improves testability
- Makes validation rules discoverable

**Good Example**:
```php
// Controller
public function store(StorePatientRequest $request)
{
    $validated = $request->validated();
    // ...
}

// app/Http/Requests/StorePatientRequest.php
class StorePatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create-patients');
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required' => 'Le prénom est obligatoire',
            'email.unique' => 'Cet email est déjà utilisé',
        ];
    }
}
```

**Bad Example**:
```php
// ❌ NEVER DO THIS
public function store(Request $request)
{
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
    ]);
    // ...
}
```

### 2. FormRequest Naming Convention

| Action | Naming Pattern | Example |
|--------|---------------|---------|
| Create | `Store{Model}Request` | `StorePatientRequest` |
| Update | `Update{Model}Request` | `UpdatePatientRequest` |
| Delete | Usually no FormRequest needed | - |
| Custom | `{Action}{Model}Request` | `ApproveInvoiceRequest` |

**Namespace Organization**:
- Admin requests: `App\Http\Requests\Admin\`
- Public requests: `App\Http\Requests\`
- API requests: `App\Http\Requests\Api\`

### 3. Authorization Method

Every FormRequest MUST implement proper authorization:

```php
public function authorize(): bool
{
    // Option 1: Permission-based (recommended)
    return $this->user()->can('create-patients');

    // Option 2: Role-based
    return $this->user()->hasRole('admin');

    // Option 3: Policy-based
    return $this->user()->can('update', $this->route('patient'));

    // ❌ NEVER return true without checking
    // ❌ NEVER return false (creates unused classes)
}
```

### 4. Validation Rules Standards

#### Required Fields
- Always specify `required` first
- Use `nullable` for optional fields explicitly
- Never leave fields without `required` or `nullable`

```php
'patient_id' => 'required|exists:patients,id',      // Required
'insurance_id' => 'nullable|exists:insurances,id',  // Optional
'notes' => 'nullable|string',                        // Optional
```

#### Boolean Fields
- Always provide default values in the form
- Use `boolean` validation rule
- NEVER use `required` with boolean (causes 419 errors)

```php
// Backend validation
'is_renewable' => 'boolean',
'requires_id_verification' => 'boolean',

// Frontend form (Vue)
const form = useForm({
    is_renewable: false,           // Default value required
    requires_id_verification: false, // Default value required
});
```

#### Numeric Fields
- Always specify `numeric` or `integer`
- Add `min` and `max` constraints
- Use `decimal:2` for currency

```php
'subtotal' => 'required|numeric|min:0',
'tax_rate' => 'required|numeric|min:0|max:100',
'quantity' => 'required|integer|min:1',
```

#### Date Fields
- Use `date` for simple dates
- Use `after:field` or `before:field` for comparisons
- Format dates as `Y-m-d` from frontend

```php
'issue_date' => 'required|date',
'due_date' => 'required|date|after:issue_date',
'appointment_date' => 'required|date|after_or_equal:today',
```

#### Array Validation
- Validate array structure
- Validate nested items

```php
'medications' => 'required|array|min:1',
'medications.*.name' => 'required|string',
'medications.*.dosage' => 'required|string',
'medications.*.frequency' => 'required|string',
'medications.*.duration' => 'nullable|string',
```

### 5. Custom Error Messages

**Always provide French error messages** for required fields and complex rules:

```php
public function messages(): array
{
    return [
        // Required fields
        'patient_id.required' => 'Le patient est obligatoire',
        'patient_id.exists' => 'Le patient sélectionné n\'existe pas',

        // Type validation
        'subtotal.numeric' => 'Le sous-total doit être un nombre',
        'tax_rate.min' => 'Le taux de taxe doit être positif',
        'tax_rate.max' => 'Le taux de taxe ne peut pas dépasser 100%',

        // Array validation
        'medications.required' => 'Au moins un médicament est obligatoire',
        'medications.*.name.required' => 'Le nom du médicament est obligatoire',
    ];
}
```

### 6. Frontend-Backend Sync

**Critical Rule**: Frontend form fields MUST match backend validation rules EXACTLY.

#### Before Creating a Form:
1. Read the controller validation rules first
2. Check if a FormRequest exists
3. Map all validated fields to form data
4. Add default values for boolean fields
5. Use correct field names (no guessing)

#### Common Mismatches to Avoid:

| ❌ Frontend (Wrong) | ✅ Backend (Correct) | Issue |
|-------------------|---------------------|-------|
| `symptoms` | `history_of_present_illness` | Field name mismatch |
| `notes` | `private_notes` | Field name mismatch |
| `total` (calculated) | `subtotal` (required) | Missing required field |
| Missing boolean | `referral_needed: false` | Causes 419 errors |

#### Example: Matching Form to Validation

**Controller Validation**:
```php
$request->validate([
    'patient_id' => 'required|exists:patients,id',
    'subtotal' => 'required|numeric|min:0',
    'tax_rate' => 'required|numeric|min:0|max:100',
    'discount' => 'nullable|numeric|min:0',
    'referral_needed' => 'boolean',
]);
```

**Correct Vue Form**:
```typescript
const form = useForm({
    patient_id: '',           // ✅ Matches
    subtotal: 0,             // ✅ Matches
    tax_rate: 0,             // ✅ Matches
    discount: 0,             // ✅ Matches (nullable = send 0)
    referral_needed: false,  // ✅ Boolean with default
});
```

### 7. Calculated Fields

**Rule**: Backend MUST calculate final values, not trust frontend.

**Server-Side Calculation Pattern**:
```php
// Invoice Model - boot() method
static::creating(function ($invoice) {
    $invoice->calculateAmounts();
});

static::updating(function ($invoice) {
    $invoice->calculateAmounts();
});

// Invoice Model - calculateAmounts() method
public function calculateAmounts()
{
    $this->tax_amount = ($this->subtotal - $this->discount) * ($this->tax_rate / 100);
    $this->total = $this->subtotal - $this->discount + $this->tax_amount;
    $this->balance = $this->total - $this->paid_amount;
}
```

**What Frontend Should Send**:
- ✅ `subtotal` (raw input)
- ✅ `tax_rate` (percentage)
- ✅ `discount` (raw input)
- ❌ `tax_amount` (calculated)
- ❌ `total` (calculated)
- ❌ `balance` (calculated)

### 8. Common Validation Patterns

#### User Input (Names, Text)
```php
'first_name' => 'required|string|max:255',
'last_name' => 'required|string|max:255',
'email' => 'required|email|max:255|unique:users,email',
'notes' => 'nullable|string|max:5000',
```

#### Foreign Keys
```php
'patient_id' => 'required|exists:patients,id',
'doctor_id' => 'required|exists:doctors,id',
'appointment_id' => 'nullable|exists:appointments,id',
```

#### Enum Values
```php
'status' => 'required|in:pending,confirmed,completed,cancelled',
'prescription_type' => 'required|in:initial,renewal,chronic,acute,preventive',
'payment_method' => 'required|in:cash,credit_card,debit_card,bank_transfer,check',
```

#### Prices and Currency
```php
'subtotal' => 'required|numeric|min:0',
'discount' => 'nullable|numeric|min:0',
'insurance_coverage' => 'nullable|numeric|min:0',
```

#### Medical Fields
```php
'height' => 'nullable|numeric|min:0|max:300',  // cm
'weight' => 'nullable|numeric|min:0|max:500',  // kg
'blood_pressure_systolic' => 'nullable|integer|min:50|max:250',
'blood_pressure_diastolic' => 'nullable|integer|min:30|max:150',
'heart_rate' => 'nullable|integer|min:30|max:200',  // bpm
```

## Error Handling

### 419 Errors (CSRF/Validation Issues)

**Common Causes**:
1. Missing boolean fields with default values
2. Field name mismatch between frontend/backend
3. Missing required fields in frontend form
4. Session state inconsistency during validation

**Debugging Steps**:
1. Check browser console for exact error
2. Use `mcp__laravel-boost__last-error` tool
3. Compare frontend form fields vs backend validation
4. Verify boolean fields have default `false` values
5. Check field naming (e.g., `symptoms` vs `history_of_present_illness`)

### 422 Validation Errors

**Good Practice**: These are EXPECTED errors for user input validation.

**Frontend Handling**:
```typescript
form.post(route('admin.patients.store'), {
    onError: (errors) => {
        // Inertia automatically displays errors
        // Errors available in template as `form.errors.field_name`
    }
});
```

**Backend Messages**:
```php
public function messages(): array
{
    return [
        'email.unique' => 'Cet email est déjà utilisé',
        'appointment_date.after' => 'La date doit être dans le futur',
    ];
}
```

## Testing Validation

### Unit Testing FormRequests

```php
use Tests\TestCase;

it('validates required fields', function () {
    $request = new StorePatientRequest();

    $rules = $request->rules();

    expect($rules['patient_id'])->toContain('required');
    expect($rules['email'])->toContain('email');
});
```

### Feature Testing Controllers

```php
it('creates a patient with valid data', function () {
    $admin = User::factory()->create();
    $admin->givePermissionTo('create-patients');

    $response = $this->actingAs($admin)
        ->post(route('admin.patients.store'), [
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            // ... all required fields
        ]);

    $response->assertSuccessful();
});

it('validates required patient fields', function ($field) {
    $admin = User::factory()->create();
    $data = [/* valid data */];
    unset($data[$field]);

    $response = $this->actingAs($admin)
        ->post(route('admin.patients.store'), $data);

    $response->assertSessionHasErrors($field);
})->with(['first_name', 'last_name', 'email']);
```

## Migration Checklist

When creating or updating a controller, follow this checklist:

- [ ] Create FormRequest classes (`StoreXRequest`, `UpdateXRequest`)
- [ ] Implement `authorize()` method with permission check
- [ ] Copy validation rules from controller to FormRequest
- [ ] Add French error messages for all required/complex rules
- [ ] Update controller to use FormRequest instead of `Request`
- [ ] Verify frontend form fields match backend validation
- [ ] Add default values for boolean fields
- [ ] Test with valid data
- [ ] Test with invalid data (missing required fields)
- [ ] Test with edge cases (max lengths, min values)
- [ ] Run `vendor/bin/pint` to format code
- [ ] Document any calculated fields

## Reference Files

- **Invoice Example**: `app/Http/Requests/StoreInvoiceRequest.php`
- **Prescription Example**: `app/Http/Requests/StorePrescriptionRequest.php`
- **Medical Record Example**: `app/Http/Requests/StoreMedicalRecordRequest.php`
- **Admin Appointment Example**: `app/Http/Requests/Admin/StoreAppointmentRequest.php`

## Questions?

If validation behavior is unclear:
1. Check this document first
2. Look at existing FormRequest examples
3. Read Laravel validation docs: https://laravel.com/docs/validation
4. Ask in team chat

---

**Remember**: Proper validation prevents 419 errors, security issues, and data inconsistencies. Take the time to do it right!
