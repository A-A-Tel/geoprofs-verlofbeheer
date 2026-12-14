<?php

namespace App\Events;

use App\LeaveNotificationType;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LeaveAction implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private int $managerId;

    private int $leaveId;

    private LeaveNotificationType $notificationType;

    /**
     * Create a new event instance.
     */
    public function __construct(int $managerId, int $leaveId, LeaveNotificationType $notificationType)
    {
        $this->managerId = $managerId;
        $this->leaveId = $leaveId;
        $this->notificationType = $notificationType;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("notifications.$this->managerId"),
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
            'type' => $this->notificationType->value,
        ];
    }
}
