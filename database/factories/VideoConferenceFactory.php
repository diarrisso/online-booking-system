<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\VideoConference;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class VideoConferenceFactory extends Factory
{
    protected $model = VideoConference::class;

    public function definition(): array
    {
        $scheduledAt = $this->faker->dateTimeBetween('now', '+1 month');
        $status = $this->faker->randomElement(['scheduled', 'active', 'completed', 'cancelled']);

        $startedAt = null;
        $endedAt = null;
        $durationMinutes = null;

        if (in_array($status, ['active', 'completed'])) {
            $startedAt = $this->faker->dateTimeBetween('-2 hours', 'now');
            if ($status === 'completed') {
                $endedAt = $this->faker->dateTimeBetween($startedAt, 'now');
                $durationMinutes = $this->faker->numberBetween(15, 90);
            }
        }

        $host = User::whereHas('roles', function ($query) {
            $query->where('name', 'doctor');
        })->inRandomOrder()->first() ?? User::factory()->create();
        $patient = Patient::inRandomOrder()->first() ?? Patient::factory()->create();

        return [
            'appointment_id' => $this->faker->optional(0.5)->randomElement(
                Appointment::pluck('id')->toArray() ?: [null]
            ),
            'meeting_id' => 'meet_'.Str::random(20),
            'meeting_link' => 'https://meet.jit.si/'.'meet_'.Str::random(20),
            'host_id' => $host->id,
            'patient_id' => $patient->id,
            'scheduled_at' => $scheduledAt,
            'started_at' => $startedAt,
            'ended_at' => $endedAt,
            'duration_minutes' => $durationMinutes,
            'status' => $status,
            'meeting_password' => $this->faker->optional(0.5)->numerify('####'),
            'notes' => $this->faker->optional(0.6)->paragraph(),
        ];
    }

    /**
     * Indicate that the video conference is scheduled.
     */
    public function scheduled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'scheduled',
            'started_at' => null,
            'ended_at' => null,
            'duration_minutes' => null,
            'scheduled_at' => $this->faker->dateTimeBetween('now', '+1 month'),
        ]);
    }

    /**
     * Indicate that the video conference is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'started_at' => $this->faker->dateTimeBetween('-1 hour', 'now'),
            'ended_at' => null,
            'duration_minutes' => null,
        ]);
    }

    /**
     * Indicate that the video conference is completed.
     */
    public function completed(): static
    {
        $startedAt = $this->faker->dateTimeBetween('-1 week', '-1 hour');
        $durationMinutes = $this->faker->numberBetween(15, 90);

        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'started_at' => $startedAt,
            'ended_at' => (clone $startedAt)->modify("+{$durationMinutes} minutes"),
            'duration_minutes' => $durationMinutes,
        ]);
    }

    /**
     * Indicate that the video conference is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'cancelled',
            'started_at' => null,
            'ended_at' => null,
            'duration_minutes' => null,
        ]);
    }

    /**
     * Create a conference for today.
     */
    public function today(): static
    {
        return $this->state(fn (array $attributes) => [
            'scheduled_at' => $this->faker->dateTimeBetween('now', 'today 23:59:59'),
        ]);
    }
}
