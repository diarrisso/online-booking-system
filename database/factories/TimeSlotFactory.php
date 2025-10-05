<?php

namespace Database\Factories;

use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    protected $model = TimeSlot::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startHour = $this->faker->numberBetween(8, 16);
        $startMinute = $this->faker->randomElement([0, 30]);

        $startTime = sprintf('%02d:%02d:00', $startHour, $startMinute);
        $endTime = sprintf('%02d:%02d:00', $startHour, $startMinute + 30);

        return [
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
    }
}
