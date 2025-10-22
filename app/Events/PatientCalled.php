<?php

namespace App\Events;

use App\Models\WaitingRoom;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PatientCalled implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public WaitingRoom $waitingRoom;

    public string $patientName;

    public string $doctorName;

    /**
     * Create a new event instance.
     */
    public function __construct(WaitingRoom $waitingRoom, string $patientName, string $doctorName)
    {
        $this->waitingRoom = $waitingRoom;
        $this->patientName = $patientName;
        $this->doctorName = $doctorName;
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
            new Channel('waiting-room-display'),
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
            'doctor_name' => $this->doctorName,
            'queue_position' => $this->waitingRoom->queue_position,
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'patient.called';
    }
}
