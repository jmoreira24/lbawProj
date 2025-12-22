<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CustomerNotificationEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $notificationId;
    public $message;
    public $type;
    public $customerId;

    // Create a new event instance
    public function __construct(int $customerId, int $notificationId, string $message, string $type)
    {
        $this->customerId = $customerId;
        $this->notificationId = $notificationId;
        $this->message = $message;
        $this->type = $type;
    }

    // Channels the event should broadcast on
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('customer.' . $this->customerId),
        ];
    }

    // Event's broadcast name
    public function broadcastAs(): string
    {
        return 'notification.new';
    }

    // Data to broadcast with the event
    public function broadcastWith(): array
    {
        return [
            'id' => $this->notificationId,
            'message' => $this->message,
            'type' => $this->type,
        ];
    }
}
