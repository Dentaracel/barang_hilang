<?php

namespace App\Events;

use App\Models\SupportMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SupportMessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public SupportMessage $message)
    {
        $this->message->loadMissing('user:id,name');
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('cs.chat.'.$this->message->support_ticket_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'support.message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'support_ticket_id' => $this->message->support_ticket_id,
            'user_id' => $this->message->user_id,
            'is_admin' => $this->message->is_admin,
            'sender_name' => $this->message->is_admin ? 'Admin' : ($this->message->user?->name ?? 'User'),
            'body' => $this->message->body,
            'time_formatted' => $this->message->created_at?->timezone('Asia/Jakarta')->format('H:i'),
        ];
    }
}
