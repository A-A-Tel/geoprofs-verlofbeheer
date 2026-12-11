<?php

namespace App\Events;

use App\LeaveNotificationType;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaveForwarded
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private int $departmentManagerId;
    private int $leaveId;

    /**
     * Create a new event instance.
     */
    public function __construct(int $departmentManagerId, int $leaveId)
    {
        $this->departmentManagerId = $departmentManagerId;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("notifications.$this->departmentManagerId"),
        ];
    }

    /**
     * Get the data to broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'leave_id' => $this->leaveId,
            'type' => LeaveNotificationType::Forwarded,
        ];
    }
}
