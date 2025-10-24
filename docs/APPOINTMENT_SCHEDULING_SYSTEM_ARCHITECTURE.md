# Professional Appointment Scheduling System - Architecture

## Executive Summary

This document outlines a comprehensive, enterprise-grade appointment scheduling system designed for medical practices. The system features automatic time slot generation, intelligent holiday management, per-doctor schedules, and conflict prevention.

## Current System Analysis

### Existing Components
- **TimeSlot Model**: Basic time slot storage with doctor_id, date, start_time, end_time, is_available
- **Appointment Model**: Links patients to time slots
- **Manual Time Slot Creation**: Currently managed via admin panel (`/admin/time-slots`)
- **Working Endpoint**: `/doctor-date-slots` (returns available slots for doctor + date)

### Identified Issues
1. **No Automatic Generation**: Time slots must be manually created
2. **No Holiday Management**: No system for public holidays or clinic closures
3. **No Doctor-Specific Schedules**: No per-doctor working hours or vacations
4. **Limited Forward Planning**: No automatic 3-month rolling generation
5. **No Recurrence Patterns**: Cannot define weekly schedules

## Proposed Architecture

### 1. Database Schema

#### New Tables

##### `clinic_settings` (Singleton Configuration)
```php
Schema::create('clinic_settings', function (Blueprint $table) {
    $table->id();
    $table->string('clinic_name');
    $table->string('country_code', 2)->default('FR'); // FR, DE, CH
    $table->integer('slot_duration_minutes')->default(15); // Default slot length
    $table->integer('buffer_time_minutes')->default(5); // Time between appointments
    $table->integer('advance_booking_days')->default(90); // How far patients can book
    $table->integer('generation_window_months')->default(3); // Auto-generate 3 months ahead
    $table->boolean('allow_weekend_booking')->default(false);
    $table->json('default_working_hours')->nullable(); // Default clinic hours
    $table->timestamps();
});
```

##### `clinic_working_hours` (Clinic-Wide Hours)
```php
Schema::create('clinic_working_hours', function (Blueprint $table) {
    $table->id();
    $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
    $table->time('morning_start')->nullable();
    $table->time('morning_end')->nullable();
    $table->time('afternoon_start')->nullable();
    $table->time('afternoon_end')->nullable();
    $table->time('evening_start')->nullable();
    $table->time('evening_end')->nullable();
    $table->boolean('is_closed')->default(false);
    $table->timestamps();

    $table->unique('day_of_week');
});
```

##### `doctor_working_hours` (Per-Doctor Hours)
```php
Schema::create('doctor_working_hours', function (Blueprint $table) {
    $table->id();
    $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
    $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']);
    $table->time('morning_start')->nullable();
    $table->time('morning_end')->nullable();
    $table->time('afternoon_start')->nullable();
    $table->time('afternoon_end')->nullable();
    $table->time('evening_start')->nullable();
    $table->time('evening_end')->nullable();
    $table->boolean('is_working')->default(true); // Doctor works this day
    $table->timestamps();

    $table->unique(['doctor_id', 'day_of_week']);
    $table->index('doctor_id');
});
```

##### `public_holidays` (Country-Specific Holidays)
```php
Schema::create('public_holidays', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // e.g., "Christmas Day"
    $table->date('date');
    $table->string('country_code', 2); // FR, DE, CH, etc.
    $table->string('region')->nullable(); // Optional: Bayern, Île-de-France, etc.
    $table->boolean('is_active')->default(true);
    $table->enum('type', ['public', 'bank', 'religious', 'national'])->default('public');
    $table->timestamps();

    $table->index(['date', 'country_code']);
    $table->index('country_code');
});
```

##### `clinic_closures` (Clinic-Wide Closures)
```php
Schema::create('clinic_closures', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // e.g., "Summer Vacation 2025"
    $table->date('start_date');
    $table->date('end_date');
    $table->text('reason')->nullable();
    $table->boolean('is_recurring')->default(false); // Annual recurrence
    $table->enum('recurrence_type', ['none', 'yearly', 'custom'])->default('none');
    $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamps();

    $table->index(['start_date', 'end_date']);
});
```

##### `doctor_leave` (Per-Doctor Vacations/Leave)
```php
Schema::create('doctor_leave', function (Blueprint $table) {
    $table->id();
    $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
    $table->enum('type', ['vacation', 'sick_leave', 'conference', 'training', 'personal', 'other']);
    $table->date('start_date');
    $table->date('end_date');
    $table->text('reason')->nullable();
    $table->enum('status', ['pending', 'approved', 'rejected'])->default('approved');
    $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('approved_at')->nullable();
    $table->timestamps();

    $table->index('doctor_id');
    $table->index(['start_date', 'end_date']);
});
```

##### `time_slot_generation_log` (Audit Trail)
```php
Schema::create('time_slot_generation_log', function (Blueprint $table) {
    $table->id();
    $table->date('start_date');
    $table->date('end_date');
    $table->integer('slots_created')->default(0);
    $table->integer('slots_skipped')->default(0);
    $table->json('generation_stats')->nullable(); // Details per doctor
    $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();
    $table->enum('trigger_type', ['manual', 'scheduled', 'api', 'seeder'])->default('manual');
    $table->timestamps();

    $table->index('created_at');
});
```

#### Modified Tables

##### `time_slots` (Enhanced)
```php
// Add these columns to existing time_slots table:
$table->enum('generation_source', ['manual', 'automatic', 'import'])->default('manual')->after('is_available');
$table->boolean('is_blocked')->default(false)->after('generation_source'); // Admin can block specific slots
$table->string('block_reason')->nullable()->after('is_blocked');
$table->foreignId('blocked_by')->nullable()->constrained('users')->nullOnDelete()->after('block_reason');
```

### 2. Core Services

#### `TimeSlotGeneratorService`

**Location**: `app/Services/TimeSlotGeneratorService.php`

**Responsibilities**:
- Generate time slots for all doctors for the next 3 months
- Respect doctor working hours and clinic hours
- Skip public holidays and clinic closures
- Skip doctor leave periods
- Prevent duplicate slot generation
- Maintain audit trail

**Key Methods**:
```php
class TimeSlotGeneratorService
{
    public function generateSlotsForPeriod(Carbon $startDate, Carbon $endDate, ?int $doctorId = null): int;

    public function generateSlotsForDoctor(Doctor $doctor, Carbon $startDate, Carbon $endDate): int;

    public function isWorkingDay(Carbon $date, Doctor $doctor): bool;

    public function isDoctorAvailable(Doctor $doctor, Carbon $date): bool;

    public function getWorkingHoursForDay(Doctor $doctor, Carbon $date): array;

    public function createSlotsForDay(Doctor $doctor, Carbon $date, array $workingHours): int;

    public function deleteAndRegenerateSlotsForPeriod(Carbon $startDate, Carbon $endDate, ?int $doctorId = null): int;
}
```

#### `HolidayService`

**Location**: `app/Services/HolidayService.php`

**Responsibilities**:
- Fetch public holidays from external API (optional)
- Store and manage holidays per country
- Check if a date is a holiday
- Support manual holiday entry

**Key Methods**:
```php
class HolidayService
{
    public function isPublicHoliday(Carbon $date, string $countryCode): bool;

    public function importHolidaysForYear(int $year, string $countryCode): int;

    public function addCustomHoliday(string $name, Carbon $date, string $countryCode): PublicHoliday;

    public function getHolidaysForMonth(int $month, int $year, string $countryCode): Collection;
}
```

#### `DoctorScheduleService`

**Location**: `app/Services/DoctorScheduleService.php`

**Responsibilities**:
- Manage doctor working hours
- Handle doctor leave requests
- Check doctor availability
- Calculate working time statistics

**Key Methods**:
```php
class DoctorScheduleService
{
    public function setWorkingHours(Doctor $doctor, array $weeklySchedule): void;

    public function requestLeave(Doctor $doctor, Carbon $startDate, Carbon $endDate, string $type, ?string $reason): DoctorLeave;

    public function approveLeave(DoctorLeave $leave, User $approver): void;

    public function isOnLeave(Doctor $doctor, Carbon $date): bool;

    public function getUpcomingLeave(Doctor $doctor): Collection;
}
```

### 3. Artisan Commands

#### Generate Time Slots Command
```bash
php artisan timeslots:generate
php artisan timeslots:generate --doctor=1 --from=2025-11-01 --to=2025-12-31
php artisan timeslots:generate --regenerate  # Delete and regenerate future slots
```

**Location**: `app/Console/Commands/GenerateTimeSlots.php`

#### Import Holidays Command
```bash
php artisan holidays:import --year=2025 --country=FR
php artisan holidays:import --year=2025 --country=DE --region=Bayern
```

**Location**: `app/Console/Commands/ImportHolidays.php`

### 4. Scheduled Tasks

Add to `app/Console/Kernel.php` or `routes/console.php`:

```php
// Generate slots for next 3 months every night at 2 AM
Schedule::command('timeslots:generate')->daily()->at('02:00');

// Import next year's holidays in December
Schedule::command('holidays:import --year=2026 --country=FR')
    ->yearlyOn(12, 1, '03:00');
```

### 5. Admin Interface Enhancements

#### New Admin Pages

1. **Clinic Settings** (`/admin/settings/clinic`)
   - Configure clinic name, country, default hours
   - Set slot duration and buffer time
   - Configure advance booking limits

2. **Clinic Working Hours** (`/admin/settings/working-hours`)
   - Set default clinic hours per day of week
   - Support morning, afternoon, evening shifts
   - Mark closed days

3. **Public Holidays** (`/admin/settings/holidays`)
   - List all holidays for current/next year
   - Import holidays from external API
   - Add custom holidays manually
   - Filter by country/region

4. **Clinic Closures** (`/admin/settings/closures`)
   - Define vacation periods (e.g., Christmas closure)
   - Set recurring annual closures
   - View impact on appointments

5. **Doctor Schedules** (`/admin/doctors/{id}/schedule`)
   - Per-doctor working hours (override clinic defaults)
   - Doctor leave management
   - View doctor availability calendar
   - Approve/reject leave requests

6. **Time Slot Management** (`/admin/time-slots`)
   - Enhanced bulk actions
   - Filter by doctor, date range, status
   - Block/unblock specific slots
   - Trigger manual regeneration

### 6. API Endpoints

#### For Admin
```
GET    /admin/settings/clinic
PUT    /admin/settings/clinic
GET    /admin/settings/working-hours
POST   /admin/settings/working-hours
GET    /admin/settings/holidays
POST   /admin/settings/holidays
POST   /admin/settings/holidays/import
GET    /admin/settings/closures
POST   /admin/settings/closures
GET    /admin/doctors/{id}/schedule
PUT    /admin/doctors/{id}/schedule
POST   /admin/doctors/{id}/leave
POST   /admin/time-slots/generate
DELETE /admin/time-slots/regenerate
```

#### For Patients (Enhanced)
```
GET    /api/available-dates?doctor_id=1&month=2025-11  # Returns dates with availability
GET    /api/doctor-date-slots?doctorId=1&date=2025-11-15  # Existing, enhanced
```

### 7. Conflict Prevention

#### Validation Rules

1. **No Double Booking**
   - Existing: Check `is_available` flag on time_slot
   - Enhanced: Lock time slot during booking transaction

2. **No Booking on Holidays**
   - Check `public_holidays` table before slot creation
   - Skip holidays during automatic generation

3. **No Booking During Clinic Closures**
   - Check `clinic_closures` table
   - Prevent slot creation during closure periods

4. **Respect Doctor Leave**
   - Check `doctor_leave` table
   - Skip leave dates during generation
   - Show warning when doctor has upcoming leave

5. **Respect Working Hours**
   - Validate against `doctor_working_hours`
   - Fallback to `clinic_working_hours`
   - Prevent manual slot creation outside hours

### 8. User Experience Improvements

#### Patient Booking Flow
1. Select doctor
2. View calendar with available dates (highlighted)
3. Select date
4. View available time slots for that day
5. Select slot and confirm

#### Admin Booking Flow
1. Select patient
2. Select doctor
3. View real-time availability calendar
4. Select date
5. View available slots
6. Confirm booking

### 9. Performance Optimizations

#### Database Indexes
```php
// Already exists (from your migration):
- time_slots: (doctor_id, date, is_available)
- time_slots: (date, is_available)

// New indexes needed:
- public_holidays: (date, country_code)
- doctor_leave: (doctor_id, start_date, end_date)
- clinic_closures: (start_date, end_date)
```

#### Caching Strategy
```php
// Cache available dates per doctor per month
Cache::remember("doctor:{$doctorId}:available-dates:{$year}-{$month}", 3600, function() {
    // Return array of dates with availability count
});

// Cache holidays per country per year
Cache::remember("holidays:{$countryCode}:{$year}", 86400 * 30, function() {
    // Return all holidays for year
});
```

### 10. Testing Strategy

#### Unit Tests
- `TimeSlotGeneratorService` logic
- `HolidayService` date calculations
- `DoctorScheduleService` availability checks
- Conflict detection logic

#### Feature Tests
- Time slot generation command
- Holiday import command
- Booking with conflict scenarios
- Admin CRUD operations

#### Integration Tests
- End-to-end booking flow (patient)
- End-to-end booking flow (admin)
- Automatic nightly generation
- Calendar availability API

## Implementation Phases

### Phase 1: Foundation (Week 1-2)
1. Create new database tables and migrations
2. Create Eloquent models with relationships
3. Implement `TimeSlotGeneratorService` core logic
4. Create artisan command for generation
5. Test basic slot generation

### Phase 2: Holiday & Schedule Management (Week 3-4)
1. Implement `HolidayService`
2. Implement `DoctorScheduleService`
3. Create admin UI for clinic settings
4. Create admin UI for working hours
5. Create admin UI for holidays

### Phase 3: Leave & Closures (Week 5)
1. Implement clinic closures management
2. Implement doctor leave system
3. Create admin UI for closures
4. Create admin UI for doctor schedules
5. Integrate leave into slot generation

### Phase 4: Enhanced UX (Week 6)
1. Enhance patient booking calendar
2. Enhance admin booking interface
3. Add availability highlighting
4. Add conflict warnings
5. Improve error messages

### Phase 5: Automation & Polish (Week 7)
1. Set up scheduled tasks
2. Add caching layer
3. Performance optimization
4. Comprehensive testing
5. Documentation

## External APIs for Holidays

### Recommended Services

1. **Nager.Date** (Free, Open Source)
   - API: `https://date.nager.at/api/v3/publicholidays/{year}/{countryCode}`
   - Supports: 100+ countries
   - No API key needed
   - Usage: `curl https://date.nager.at/api/v3/publicholidays/2025/FR`

2. **Calendarific** (Freemium)
   - API: `https://calendarific.com/api/v2/holidays`
   - Supports: 230+ countries
   - Free tier: 1000 calls/month
   - Requires API key

3. **Abstract API** (Freemium)
   - API: `https://holidays.abstractapi.com/v1/`
   - Supports: Global coverage
   - Free tier: 1000 calls/month

## Configuration Examples

### Default Clinic Settings
```php
[
    'clinic_name' => 'Cabinet Médical Dupont',
    'country_code' => 'FR',
    'slot_duration_minutes' => 15,
    'buffer_time_minutes' => 5,
    'advance_booking_days' => 90,
    'generation_window_months' => 3,
    'allow_weekend_booking' => false,
]
```

### Example Working Hours (Clinic-Wide)
```php
// Monday-Friday: 8:00-12:00, 14:00-18:00
// Saturday: 9:00-12:00
// Sunday: Closed
[
    'monday' => ['morning' => ['08:00', '12:00'], 'afternoon' => ['14:00', '18:00']],
    'tuesday' => ['morning' => ['08:00', '12:00'], 'afternoon' => ['14:00', '18:00']],
    'wednesday' => ['morning' => ['08:00', '12:00'], 'afternoon' => ['14:00', '18:00']],
    'thursday' => ['morning' => ['08:00', '12:00'], 'afternoon' => ['14:00', '18:00']],
    'friday' => ['morning' => ['08:00', '12:00'], 'afternoon' => ['14:00', '18:00']],
    'saturday' => ['morning' => ['09:00', '12:00']],
    'sunday' => ['closed' => true],
]
```

### Example Doctor Override
```php
// Dr. Schmidt works Tuesday-Saturday (different from clinic default)
[
    'tuesday' => ['morning' => ['09:00', '13:00'], 'afternoon' => ['15:00', '19:00']],
    'wednesday' => ['morning' => ['09:00', '13:00'], 'afternoon' => ['15:00', '19:00']],
    'thursday' => ['morning' => ['09:00', '13:00'], 'afternoon' => ['15:00', '19:00']],
    'friday' => ['morning' => ['09:00', '13:00'], 'afternoon' => ['15:00', '19:00']],
    'saturday' => ['morning' => ['09:00', '12:00']],
]
```

## Security Considerations

1. **Authorization**
   - Only admin can modify clinic settings
   - Only admin can approve doctor leave
   - Doctors can request leave but not approve
   - Patients can only view available slots

2. **Validation**
   - Prevent slot creation in the past
   - Validate date ranges (start < end)
   - Validate time ranges (start < end)
   - Prevent overlapping leave periods

3. **Audit Trail**
   - Log all slot generation activities
   - Log holiday imports
   - Log clinic closure changes
   - Track who created/modified schedules

## Benefits of This System

1. **Automation**: Set it up once, runs forever
2. **Flexibility**: Per-doctor schedules, holidays, leave
3. **Accuracy**: No manual errors, conflict-free
4. **Professional**: Market-leading feature set
5. **Scalability**: Handles multiple doctors, locations
6. **Compliance**: Audit trail for medical regulations
7. **User-Friendly**: Simple setup, intuitive interface
8. **Extensible**: Easy to add features (multi-location, resources, etc.)

## Future Enhancements

1. **Multi-Location Support**: Different clinics with different hours
2. **Room/Resource Management**: Book exam rooms, equipment
3. **Appointment Types with Duration**: Different slot lengths per type
4. **Smart Scheduling**: ML-based optimal slot suggestions
5. **Waitlist Management**: Auto-fill cancelled slots
6. **Online Payment Integration**: Deposit for appointments
7. **SMS Reminders**: Automated reminders via Twilio
8. **Mobile App**: Native iOS/Android apps
9. **Patient Preferences**: Preferred doctors, time slots
10. **Analytics Dashboard**: Utilization rates, no-show patterns

---

**Document Version**: 1.0
**Last Updated**: 2025-10-23
**Author**: Claude Code (Anthropic)
**Status**: Ready for Implementation
