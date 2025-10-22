<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Message;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MessageFactory extends Factory
{
    protected $model = Message::class;

    public function definition(): array
    {
        $sender = User::inRandomOrder()->first() ?? User::factory()->create();
        $recipient = User::where('id', '!=', $sender->id)->inRandomOrder()->first() ?? User::factory()->create();

        return [
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'subject' => $this->faker->optional(0.7)->sentence(),
            'message' => $this->faker->paragraph(3),
            'is_read' => $this->faker->boolean(30),
            'read_at' => $this->faker->optional(0.3)->dateTimeBetween('-1 week', 'now'),
            'parent_id' => null,
            'appointment_id' => $this->faker->optional(0.3)->randomElement(
                Appointment::pluck('id')->toArray() ?: [null]
            ),
        ];
    }

    /**
     * Indicate that the message is unread.
     */
    public function unread(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => false,
            'read_at' => null,
        ]);
    }

    /**
     * Indicate that the message is read.
     */
    public function read(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
            'read_at' => $this->faker->dateTimeBetween('-1 week', 'now'),
        ]);
    }

    /**
     * Create a reply to another message.
     */
    public function reply(Message $parent): static
    {
        return $this->state(fn (array $attributes) => [
            'parent_id' => $parent->id,
            'sender_id' => $parent->recipient_id,
            'recipient_id' => $parent->sender_id,
            'subject' => 'Re: '.$parent->subject,
        ]);
    }
}
