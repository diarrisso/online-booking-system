# Appointment Scheduling System - Implementation Guide

## Quick Start: Immediate Implementation Steps

This guide provides step-by-step instructions to implement the professional appointment scheduling system described in `APPOINTMENT_SCHEDULING_SYSTEM_ARCHITECTURE.md`.

## Prerequisites

- Laravel 12 installed and configured
- Database access (MySQL 8.0)
- Admin access to the system
- Understanding of Laravel migrations, models, services

## Phase 1: Database Foundation (Day 1-2)

### Step 1.1: Create Migrations

Create all necessary database migrations in this order:

```bash
# 1. Clinic settings table
php artisan make:migration create_clinic_settings_table

# 2. Clinic working hours
php artisan make:migration create_clinic_working_hours_table

# 3. Doctor working hours
php artisan make:migration create_doctor_working_hours_table

# 4. Public holidays
php artisan make:migration create_public_holidays_table

# 5. Clinic closures
php artisan make:migration create_clinic_closures_table

# 6. Doctor leave
php artisan make:migration create_doctor_leave_table

# 7. Time slot generation log
php artisan make:migration create_time_slot_generation_log_table

# 8. Enhance time_slots table
php artisan make:migration add_generation_fields_to_time_slots_table
```

### Step 1.2: Implement Migrations

**File**: `database/migrations/XXXX_create_clinic_settings_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_settings', function (Blueprint $table) {
            $table->id();
            $table->string('clinic_name');
            $table->string('country_code', 2)->default('FR');
            $table->integer('slot_duration_minutes')->default(15);
            $table->integer('buffer_time_minutes')->default(5);
            $table->integer('advance_booking_days')->default(90);
            $table->integer('generation_window_months')->default(3);
            $table->boolean('allow_weekend_booking')->default(false);
            $table->json('default_working_hours')->nullable();
            $table->timestamps();
        });

        // Insert default settings
        DB::table('clinic_settings')->insert([
            'clinic_name' => 'Cabinet Médical',
            'country_code' => 'FR',
            'slot_duration_minutes' => 15,
            'buffer_time_minutes' => 5,
            'advance_booking_days' => 90,
            'generation_window_months' => 3,
            'allow_weekend_booking' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_settings');
    }
};
```

**File**: `database/migrations/XXXX_create_clinic_working_hours_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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

        // Insert default clinic hours (Monday-Friday 8:00-12:00, 14:00-18:00)
        $defaultHours = [
            ['day_of_week' => 'monday', 'morning_start' => '08:00', 'morning_end' => '12:00', 'afternoon_start' => '14:00', 'afternoon_end' => '18:00'],
            ['day_of_week' => 'tuesday', 'morning_start' => '08:00', 'morning_end' => '12:00', 'afternoon_start' => '14:00', 'afternoon_end' => '18:00'],
            ['day_of_week' => 'wednesday', 'morning_start' => '08:00', 'morning_end' => '12:00', 'afternoon_start' => '14:00', 'afternoon_end' => '18:00'],
            ['day_of_week' => 'thursday', 'morning_start' => '08:00', 'morning_end' => '12:00', 'afternoon_start' => '14:00', 'afternoon_end' => '18:00'],
            ['day_of_week' => 'friday', 'morning_start' => '08:00', 'morning_end' => '12:00', 'afternoon_start' => '14:00', 'afternoon_end' => '18:00'],
            ['day_of_week' => 'saturday', 'is_closed' => true],
            ['day_of_week' => 'sunday', 'is_closed' => true],
        ];

        foreach ($defaultHours as $hours) {
            DB::table('clinic_working_hours')->insert(array_merge($hours, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_working_hours');
    }
};
```

**File**: `database/migrations/XXXX_create_doctor_working_hours_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
            $table->boolean('is_working')->default(true);
            $table->timestamps();

            $table->unique(['doctor_id', 'day_of_week']);
            $table->index('doctor_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_working_hours');
    }
};
```

**File**: `database/migrations/XXXX_create_public_holidays_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_holidays', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('date');
            $table->string('country_code', 2);
            $table->string('region')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('type', ['public', 'bank', 'religious', 'national'])->default('public');
            $table->timestamps();

            $table->index(['date', 'country_code']);
            $table->index('country_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_holidays');
    }
};
```

**File**: `database/migrations/XXXX_create_clinic_closures_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinic_closures', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->enum('recurrence_type', ['none', 'yearly', 'custom'])->default('none');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinic_closures');
    }
};
```

**File**: `database/migrations/XXXX_create_doctor_leave_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_leave');
    }
};
```

**File**: `database/migrations/XXXX_create_time_slot_generation_log_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('time_slot_generation_log', function (Blueprint $table) {
            $table->id();
            $table->date('start_date');
            $table->date('end_date');
            $table->integer('slots_created')->default(0);
            $table->integer('slots_skipped')->default(0);
            $table->json('generation_stats')->nullable();
            $table->foreignId('triggered_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('trigger_type', ['manual', 'scheduled', 'api', 'seeder'])->default('manual');
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_slot_generation_log');
    }
};
```

**File**: `database/migrations/XXXX_add_generation_fields_to_time_slots_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->enum('generation_source', ['manual', 'automatic', 'import'])
                ->default('manual')
                ->after('is_available');
            $table->boolean('is_blocked')->default(false)->after('generation_source');
            $table->string('block_reason')->nullable()->after('is_blocked');
            $table->foreignId('blocked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->after('block_reason');

            $table->index(['doctor_id', 'date', 'is_available', 'is_blocked']);
        });
    }

    public function down(): void
    {
        Schema::table('time_slots', function (Blueprint $table) {
            $table->dropIndex(['doctor_id', 'date', 'is_available', 'is_blocked']);
            $table->dropForeign(['blocked_by']);
            $table->dropColumn(['generation_source', 'is_blocked', 'block_reason', 'blocked_by']);
        });
    }
};
```

### Step 1.3: Run Migrations

```bash
php artisan migrate
```

## Phase 2: Eloquent Models (Day 2-3)

### Step 2.1: Create Models

```bash
php artisan make:model ClinicSettings
php artisan make:model ClinicWorkingHours
php artisan make:model DoctorWorkingHours
php artisan make:model PublicHoliday
php artisan make:model ClinicClosure
php artisan make:model DoctorLeave
php artisan make:model TimeSlotGenerationLog
```

### Step 2.2: Implement Models

**File**: `app/Models/ClinicSettings.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicSettings extends Model
{
    protected $fillable = [
        'clinic_name',
        'country_code',
        'slot_duration_minutes',
        'buffer_time_minutes',
        'advance_booking_days',
        'generation_window_months',
        'allow_weekend_booking',
        'default_working_hours',
    ];

    protected $casts = [
        'allow_weekend_booking' => 'boolean',
        'default_working_hours' => 'array',
        'slot_duration_minutes' => 'integer',
        'buffer_time_minutes' => 'integer',
        'advance_booking_days' => 'integer',
        'generation_window_months' => 'integer',
    ];

    /**
     * Get singleton instance
     */
    public static function instance(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'clinic_name' => 'Cabinet Médical',
                'country_code' => 'FR',
                'slot_duration_minutes' => 15,
                'buffer_time_minutes' => 5,
                'advance_booking_days' => 90,
                'generation_window_months' => 3,
                'allow_weekend_booking' => false,
            ]
        );
    }
}
```

**File**: `app/Models/ClinicWorkingHours.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClinicWorkingHours extends Model
{
    protected $fillable = [
        'day_of_week',
        'morning_start',
        'morning_end',
        'afternoon_start',
        'afternoon_end',
        'evening_start',
        'evening_end',
        'is_closed',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
        'morning_start' => 'datetime:H:i',
        'morning_end' => 'datetime:H:i',
        'afternoon_start' => 'datetime:H:i',
        'afternoon_end' => 'datetime:H:i',
        'evening_start' => 'datetime:H:i',
        'evening_end' => 'datetime:H:i',
    ];
}
```

**File**: `app/Models/DoctorWorkingHours.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorWorkingHours extends Model
{
    protected $fillable = [
        'doctor_id',
        'day_of_week',
        'morning_start',
        'morning_end',
        'afternoon_start',
        'afternoon_end',
        'evening_start',
        'evening_end',
        'is_working',
    ];

    protected $casts = [
        'is_working' => 'boolean',
        'morning_start' => 'datetime:H:i',
        'morning_end' => 'datetime:H:i',
        'afternoon_start' => 'datetime:H:i',
        'afternoon_end' => 'datetime:H:i',
        'evening_start' => 'datetime:H:i',
        'evening_end' => 'datetime:H:i',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
```

**File**: `app/Models/PublicHoliday.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicHoliday extends Model
{
    protected $fillable = [
        'name',
        'date',
        'country_code',
        'region',
        'is_active',
        'type',
    ];

    protected $casts = [
        'date' => 'date',
        'is_active' => 'boolean',
    ];
}
```

**File**: `app/Models/ClinicClosure.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClinicClosure extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'reason',
        'is_recurring',
        'recurrence_type',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_recurring' => 'boolean',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
```

**File**: `app/Models/DoctorLeave.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorLeave extends Model
{
    protected $fillable = [
        'doctor_id',
        'type',
        'start_date',
        'end_date',
        'reason',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
```

**File**: `app/Models/TimeSlotGenerationLog.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TimeSlotGenerationLog extends Model
{
    protected $fillable = [
        'start_date',
        'end_date',
        'slots_created',
        'slots_skipped',
        'generation_stats',
        'triggered_by',
        'trigger_type',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'slots_created' => 'integer',
        'slots_skipped' => 'integer',
        'generation_stats' => 'array',
    ];

    public function triggerer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'triggered_by');
    }
}
```

### Step 2.3: Update Doctor Model

Add relationships to `app/Models/Doctor.php`:

```php
public function workingHours(): HasMany
{
    return $this->hasMany(DoctorWorkingHours::class);
}

public function leave(): HasMany
{
    return $this->hasMany(DoctorLeave::class);
}

public function upcomingLeave(): HasMany
{
    return $this->hasMany(DoctorLeave::class)
        ->where('start_date', '>=', now())
        ->where('status', 'approved')
        ->orderBy('start_date');
}
```

## Phase 3: Core Services (Day 3-5)

### Step 3.1: Create TimeSlotGeneratorService

**File**: `app/Services/TimeSlotGeneratorService.php`

```php
<?php

namespace App\Services;

use App\Models\ClinicClosure;
use App\Models\ClinicSettings;
use App\Models\ClinicWorkingHours;
use App\Models\Doctor;
use App\Models\DoctorLeave;
use App\Models\PublicHoliday;
use App\Models\TimeSlot;
use App\Models\TimeSlotGenerationLog;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TimeSlotGeneratorService
{
    protected ClinicSettings $settings;

    public function __construct()
    {
        $this->settings = ClinicSettings::instance();
    }

    /**
     * Generate time slots for all doctors for the next N months
     */
    public function generateSlotsForPeriod(
        Carbon $startDate,
        Carbon $endDate,
        ?int $doctorId = null
    ): int {
        $totalCreated = 0;
        $totalSkipped = 0;
        $stats = [];

        $doctors = $doctorId
            ? Doctor::where('id', $doctorId)->get()
            : Doctor::all();

        DB::beginTransaction();

        try {
            foreach ($doctors as $doctor) {
                $created = $this->generateSlotsForDoctor($doctor, $startDate, $endDate);
                $totalCreated += $created;
                $stats[$doctor->id] = ['created' => $created];
            }

            // Log generation
            TimeSlotGenerationLog::create([
                'start_date' => $startDate,
                'end_date' => $endDate,
                'slots_created' => $totalCreated,
                'slots_skipped' => $totalSkipped,
                'generation_stats' => $stats,
                'triggered_by' => auth()->id(),
                'trigger_type' => 'manual',
            ]);

            DB::commit();

            Log::info('Time slots generated', [
                'start_date' => $startDate->toDateString(),
                'end_date' => $endDate->toDateString(),
                'total_created' => $totalCreated,
            ]);

            return $totalCreated;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to generate time slots', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Generate time slots for a specific doctor
     */
    public function generateSlotsForDoctor(
        Doctor $doctor,
        Carbon $startDate,
        Carbon $endDate
    ): int {
        $created = 0;
        $period = CarbonPeriod::create($startDate, $endDate);

        foreach ($period as $date) {
            if (!$this->isWorkingDay($date, $doctor)) {
                continue;
            }

            if (!$this->isDoctorAvailable($doctor, $date)) {
                continue;
            }

            $workingHours = $this->getWorkingHoursForDay($doctor, $date);
            $created += $this->createSlotsForDay($doctor, $date, $workingHours);
        }

        return $created;
    }

    /**
     * Check if a date is a working day (not weekend, not holiday, clinic open)
     */
    public function isWorkingDay(Carbon $date, Doctor $doctor): bool
    {
        // Check if weekend and weekends not allowed
        if (!$this->settings->allow_weekend_booking && $date->isWeekend()) {
            return false;
        }

        // Check if public holiday
        if ($this->isPublicHoliday($date)) {
            return false;
        }

        // Check if clinic closed
        if ($this->isClinicClosed($date)) {
            return false;
        }

        return true;
    }

    /**
     * Check if doctor is available on a specific date
     */
    public function isDoctorAvailable(Doctor $doctor, Carbon $date): bool
    {
        return !DoctorLeave::where('doctor_id', $doctor->id)
            ->where('status', 'approved')
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->exists();
    }

    /**
     * Get working hours for a specific day
     * Priority: Doctor hours > Clinic hours
     */
    public function getWorkingHoursForDay(Doctor $doctor, Carbon $date): array
    {
        $dayOfWeek = strtolower($date->englishDayOfWeek);

        // Try doctor-specific hours first
        $doctorHours = $doctor->workingHours()
            ->where('day_of_week', $dayOfWeek)
            ->where('is_working', true)
            ->first();

        if ($doctorHours) {
            return $this->parseWorkingHours($doctorHours);
        }

        // Fallback to clinic hours
        $clinicHours = ClinicWorkingHours::where('day_of_week', $dayOfWeek)
            ->where('is_closed', false)
            ->first();

        if ($clinicHours) {
            return $this->parseWorkingHours($clinicHours);
        }

        return [];
    }

    /**
     * Parse working hours from model
     */
    protected function parseWorkingHours($hours): array
    {
        $periods = [];

        if ($hours->morning_start && $hours->morning_end) {
            $periods[] = [
                'start' => Carbon::parse($hours->morning_start),
                'end' => Carbon::parse($hours->morning_end),
                'period' => 'morning',
            ];
        }

        if ($hours->afternoon_start && $hours->afternoon_end) {
            $periods[] = [
                'start' => Carbon::parse($hours->afternoon_start),
                'end' => Carbon::parse($hours->afternoon_end),
                'period' => 'afternoon',
            ];
        }

        if ($hours->evening_start && $hours->evening_end) {
            $periods[] = [
                'start' => Carbon::parse($hours->evening_start),
                'end' => Carbon::parse($hours->evening_end),
                'period' => 'evening',
            ];
        }

        return $periods;
    }

    /**
     * Create time slots for a specific day
     */
    protected function createSlotsForDay(Doctor $doctor, Carbon $date, array $workingHours): int
    {
        $created = 0;
        $slotDuration = $this->settings->slot_duration_minutes;
        $bufferTime = $this->settings->buffer_time_minutes;

        foreach ($workingHours as $period) {
            $currentTime = $period['start']->copy();
            $endTime = $period['end'];

            while ($currentTime->lessThan($endTime)) {
                $slotEnd = $currentTime->copy()->addMinutes($slotDuration);

                // Don't create slot if it goes past period end
                if ($slotEnd->greaterThan($endTime)) {
                    break;
                }

                // Check if slot already exists
                $exists = TimeSlot::where('doctor_id', $doctor->id)
                    ->where('date', $date->toDateString())
                    ->where('start_time', $currentTime->format('H:i:s'))
                    ->exists();

                if (!$exists) {
                    TimeSlot::create([
                        'doctor_id' => $doctor->id,
                        'date' => $date->toDateString(),
                        'start_time' => $currentTime->format('H:i:s'),
                        'end_time' => $slotEnd->format('H:i:s'),
                        'day_of_week' => $date->translatedFormat('l'),
                        'period' => $period['period'],
                        'is_available' => true,
                        'generation_source' => 'automatic',
                    ]);

                    $created++;
                }

                // Move to next slot
                $currentTime->addMinutes($slotDuration + $bufferTime);
            }
        }

        return $created;
    }

    /**
     * Check if date is a public holiday
     */
    protected function isPublicHoliday(Carbon $date): bool
    {
        return PublicHoliday::where('date', $date->toDateString())
            ->where('country_code', $this->settings->country_code)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Check if clinic is closed on this date
     */
    protected function isClinicClosed(Carbon $date): bool
    {
        return ClinicClosure::where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->exists();
    }

    /**
     * Delete future slots and regenerate
     */
    public function deleteAndRegenerateSlotsForPeriod(
        Carbon $startDate,
        Carbon $endDate,
        ?int $doctorId = null
    ): int {
        $query = TimeSlot::where('date', '>=', $startDate)
            ->where('date', '<=', $endDate)
            ->where('is_available', true) // Only delete available slots
            ->where('generation_source', 'automatic'); // Only delete auto-generated

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        $deleted = $query->delete();

        Log::info('Deleted future time slots for regeneration', [
            'deleted' => $deleted,
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
        ]);

        return $this->generateSlotsForPeriod($startDate, $endDate, $doctorId);
    }
}
```

### Step 3.2: Create HolidayService

**File**: `app/Services/HolidayService.php`

```php
<?php

namespace App\Services;

use App\Models\ClinicSettings;
use App\Models\PublicHoliday;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HolidayService
{
    /**
     * Check if a date is a public holiday
     */
    public function isPublicHoliday(Carbon $date, string $countryCode): bool
    {
        return PublicHoliday::where('date', $date->toDateString())
            ->where('country_code', $countryCode)
            ->where('is_active', true)
            ->exists();
    }

    /**
     * Import holidays from Nager.Date API
     */
    public function importHolidaysForYear(int $year, string $countryCode): int
    {
        try {
            $response = Http::get("https://date.nager.at/api/v3/publicholidays/{$year}/{$countryCode}");

            if (!$response->successful()) {
                Log::error('Failed to fetch holidays from API', [
                    'year' => $year,
                    'country' => $countryCode,
                    'status' => $response->status(),
                ]);
                return 0;
            }

            $holidays = $response->json();
            $imported = 0;

            foreach ($holidays as $holiday) {
                PublicHoliday::updateOrCreate(
                    [
                        'date' => $holiday['date'],
                        'country_code' => $countryCode,
                    ],
                    [
                        'name' => $holiday['localName'] ?? $holiday['name'],
                        'is_active' => true,
                        'type' => $holiday['global'] ? 'national' : 'public',
                    ]
                );
                $imported++;
            }

            Log::info('Holidays imported successfully', [
                'year' => $year,
                'country' => $countryCode,
                'count' => $imported,
            ]);

            return $imported;
        } catch (\Exception $e) {
            Log::error('Failed to import holidays', [
                'error' => $e->getMessage(),
                'year' => $year,
                'country' => $countryCode,
            ]);
            throw $e;
        }
    }

    /**
     * Add a custom holiday manually
     */
    public function addCustomHoliday(
        string $name,
        Carbon $date,
        string $countryCode,
        string $type = 'public'
    ): PublicHoliday {
        return PublicHoliday::create([
            'name' => $name,
            'date' => $date,
            'country_code' => $countryCode,
            'type' => $type,
            'is_active' => true,
        ]);
    }

    /**
     * Get all holidays for a specific month
     */
    public function getHolidaysForMonth(int $month, int $year, string $countryCode): Collection
    {
        $startDate = Carbon::create($year, $month, 1);
        $endDate = $startDate->copy()->endOfMonth();

        return PublicHoliday::where('country_code', $countryCode)
            ->where('is_active', true)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();
    }

    /**
     * Get all holidays for a year
     */
    public function getHolidaysForYear(int $year, string $countryCode): Collection
    {
        $startDate = Carbon::create($year, 1, 1);
        $endDate = Carbon::create($year, 12, 31);

        return PublicHoliday::where('country_code', $countryCode)
            ->where('is_active', true)
            ->whereBetween('date', [$startDate, $endDate])
            ->orderBy('date')
            ->get();
    }
}
```

### Step 3.3: Test the Services

Create a test command to verify services work:

```bash
php artisan tinker

// Test TimeSlotGeneratorService
$service = app(\App\Services\TimeSlotGeneratorService::class);
$start = \Carbon\Carbon::today();
$end = $start->copy()->addMonth();
$created = $service->generateSlotsForPeriod($start, $end);
echo "Created {$created} time slots";

// Test HolidayService
$holidayService = app(\App\Services\HolidayService::class);
$imported = $holidayService->importHolidaysForYear(2025, 'FR');
echo "Imported {$imported} holidays";
```

## Phase 4: Artisan Commands (Day 5)

### Step 4.1: Create GenerateTimeSlots Command

```bash
php artisan make:command GenerateTimeSlots
```

**File**: `app/Console/Commands/GenerateTimeSlots.php`

```php
<?php

namespace App\Console\Commands;

use App\Services\TimeSlotGeneratorService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class GenerateTimeSlots extends Command
{
    protected $signature = 'timeslots:generate
                            {--doctor= : Generate for specific doctor ID}
                            {--from= : Start date (Y-m-d)}
                            {--to= : End date (Y-m-d)}
                            {--regenerate : Delete and regenerate existing slots}';

    protected $description = 'Generate time slots for doctors';

    public function handle(TimeSlotGeneratorService $service): int
    {
        $this->info('Starting time slot generation...');

        $doctorId = $this->option('doctor');
        $from = $this->option('from')
            ? Carbon::parse($this->option('from'))
            : Carbon::today();

        $to = $this->option('to')
            ? Carbon::parse($this->option('to'))
            : $from->copy()->addMonths(3);

        $regenerate = $this->option('regenerate');

        $this->line("Period: {$from->toDateString()} to {$to->toDateString()}");

        if ($doctorId) {
            $this->line("Doctor ID: {$doctorId}");
        } else {
            $this->line("Generating for all doctors");
        }

        try {
            if ($regenerate) {
                $this->warn('Regenerating slots (deleting existing auto-generated slots)...');
                $created = $service->deleteAndRegenerateSlotsForPeriod($from, $to, $doctorId);
            } else {
                $created = $service->generateSlotsForPeriod($from, $to, $doctorId);
            }

            $this->info("✓ Successfully created {$created} time slots");
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("✗ Failed to generate time slots: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
```

### Step 4.2: Create ImportHolidays Command

```bash
php artisan make:command ImportHolidays
```

**File**: `app/Console/Commands/ImportHolidays.php`

```php
<?php

namespace App\Console/Commands;

use App\Services\HolidayService;
use Illuminate\Console\Command;

class ImportHolidays extends Command
{
    protected $signature = 'holidays:import
                            {--year= : Year to import (default: current year)}
                            {--country= : Country code (FR, DE, etc.)}';

    protected $description = 'Import public holidays from external API';

    public function handle(HolidayService $service): int
    {
        $year = $this->option('year') ?? now()->year;
        $country = $this->option('country') ?? config('app.country_code', 'FR');

        $this->info("Importing holidays for {$country} - {$year}...");

        try {
            $imported = $service->importHolidaysForYear((int) $year, $country);
            $this->info("✓ Successfully imported {$imported} holidays");
            return self::SUCCESS;
        } catch (\Exception $e) {
            $this->error("✗ Failed to import holidays: {$e->getMessage()}");
            return self::FAILURE;
        }
    }
}
```

### Step 4.3: Test Commands

```bash
# Generate slots for next 3 months
php artisan timeslots:generate

# Generate for specific doctor
php artisan timeslots:generate --doctor=1

# Generate for specific period
php artisan timeslots:generate --from=2025-11-01 --to=2025-12-31

# Regenerate (delete and recreate)
php artisan timeslots:generate --regenerate

# Import holidays
php artisan holidays:import --year=2025 --country=FR
```

## Phase 5: Scheduled Tasks (Day 6)

Add to `routes/console.php`:

```php
use Illuminate\Support\Facades\Schedule;

// Generate time slots daily at 2 AM
Schedule::command('timeslots:generate')->daily()->at('02:00');

// Import next year's holidays in December
Schedule::command('holidays:import --year=' . (now()->year + 1))
    ->yearlyOn(12, 1, '03:00');
```

## Testing Your Implementation

### Manual Testing Checklist

1. **Database Setup**
   - [ ] Run all migrations successfully
   - [ ] Verify default data in clinic_settings
   - [ ] Verify default data in clinic_working_hours

2. **Time Slot Generation**
   - [ ] Run `php artisan timeslots:generate` successfully
   - [ ] Verify time_slots table has new records
   - [ ] Check time_slot_generation_log for audit trail
   - [ ] Verify slots respect clinic working hours
   - [ ] Verify no slots on weekends (if disabled)

3. **Holiday Import**
   - [ ] Run `php artisan holidays:import --year=2025 --country=FR`
   - [ ] Verify public_holidays table has records
   - [ ] Run generation again and verify no slots on holidays

4. **Admin Appointment Creation**
   - [ ] Navigate to `/admin/appointments/create`
   - [ ] Select a doctor
   - [ ] Select a date
   - [ ] Verify time slots appear correctly
   - [ ] Create an appointment successfully

## Troubleshooting

### No time slots generated
- Check clinic_working_hours table has data
- Verify doctors exist in database
- Check logs in time_slot_generation_log
- Run: `php artisan tinker` and test service manually

### Slots appearing for holidays
- Verify public_holidays table has correct data
- Check country_code matches in clinic_settings
- Run holiday import command again

### Admin form not showing slots
- Check browser console for JavaScript errors
- Verify `/doctor-date-slots` endpoint works via curl
- Check network tab for failed requests

## Next Steps

Once Phase 1-5 are complete and tested:

1. **Phase 6**: Build admin UI for clinic settings
2. **Phase 7**: Build admin UI for doctor schedules
3. **Phase 8**: Implement doctor leave management
4. **Phase 9**: Implement clinic closures
5. **Phase 10**: Enhance patient booking calendar

Refer to the full architecture document for detailed Phase 6-10 implementation.

---

**Document Version**: 1.0
**Last Updated**: 2025-10-23
**Status**: Ready for Implementation
