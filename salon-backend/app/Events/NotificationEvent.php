<?php
// app/Events/NotificationEvent.php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Broadcasting\PrivateChannel;

class NotificationEvent implements ShouldBroadcast
{
    public $notification;
    public $userId;

    public function __construct($notification, $userId)
    {
        $this->notification = $notification;
        $this->userId = $userId;
    }

    public function broadcastOn()
{
    return new PrivateChannel('notifications.'.$this->userId);
}

    public function broadcastAs()
    {
        return 'new-notification';
    }

    public function broadcastWith()
    {
        $data = (array) $this->notification->data;

        return [
            'notification' => [
                'id' => $this->notification->id,
                'details' => $data['details'] ?? '',
                'content' => $data['content'] ?? '',
                'icon' => $data['icon'] ?? 'heroicon-o-bell',
                'read_at' => $this->notification->read_at,
                'created_at' => $this->notification->created_at->diffForHumans()
            ]
        ];
    }
}
