<?php

namespace App\Events;

use App\Models\Chat;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcast
{
    use Dispatchable, SerializesModels;

    public function __construct(public Chat $chat)
    {
        $this->chat->load(['sender', 'receiver']);
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('chat.'.$this->chat->receiver_id)];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }
}
