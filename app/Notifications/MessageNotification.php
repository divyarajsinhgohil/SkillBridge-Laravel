<?php

namespace App\Notifications;

use App\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MessageNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Message $message
    ) {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $this->message->loadMissing([
            'sender',
            'conversation.skillRequest.skill',
        ]);

        return [
            'type' => 'message_received',
            'message_id' => $this->message->id,
            'conversation_id' => $this->message->conversation_id,
            'sender_id' => $this->message->sender_id,
            'sender_name' => $this->message->sender->name,
            'message_preview' => \Illuminate\Support\Str::limit(
                $this->message->message,
                80
            ),
            'skill_name' => optional(
                optional(
                    $this->message->conversation->skillRequest
                )->skill
            )->title,
        ];
    }
}