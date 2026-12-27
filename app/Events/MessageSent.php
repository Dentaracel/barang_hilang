<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message)
    {
        $this->message->loadMissing('sender:id,name,username,avatar', 'conversation');
    }

    public function broadcastOn(): array
    {
        $conversation = $this->message->conversation;
        $recipientId = $conversation->user_one_id === $this->message->sender_id
            ? $conversation->user_two_id
            : $conversation->user_one_id;

        return [
            new PrivateChannel('chat.'.$conversation->id),
            new PrivateChannel('App.Models.User.'.$recipientId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        $sender = $this->message->sender;

        return [
            'id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $sender->name,
            'sender_username' => $sender->username,
            'sender_avatar' => $sender->avatar ? asset('storage/'.$sender->avatar) : null,
            'body' => $this->message->body,
            'image_url' => $this->message->image_url,
            'created_at' => $this->message->created_at?->toIso8601String(),
            'time_formatted' => $this->message->created_at?->timezone('Asia/Jakarta')->format('H:i'),
        ];
    }
}
