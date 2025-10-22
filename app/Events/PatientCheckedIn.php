<?php

namespace App\Events;

use App\Models\WaitingRoom;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PatientCheckedIn implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public WaitingRoom $waitingRoom;

    public string $patientName;

    public string $priority;

    /**
     * Create a new event instance.
     */
    public function __construct(WaitingRoom $waitingRoom, string $patientName, string $priority = 'normal')
    {
        $this->waitingRoom = $waitingRoom;
        $this->patientName = $patientName;
        $this->priority = $priority;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('waiting-room'),
        ];
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'waiting_room_id' => $this->waitingRoom->id,
            'patient_name' => $this->patientName,
            'priority' => $this->priority,
            'queue_position' => $this->waitingRoom->queue_position,
            'checked_in_at' => $this->waitingRoom->checked_in_at?->toIso8601String(),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'patient.checked-in';
    }
}
