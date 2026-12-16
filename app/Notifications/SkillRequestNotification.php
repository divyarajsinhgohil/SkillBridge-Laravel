<?php

namespace App\Notifications;

use App\Models\SkillRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SkillRequestNotification extends Notification
{
    use Queueable;

    public function __construct(
        public SkillRequest $skillRequest,
        public string $type
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $skill = $this->skillRequest->skill;

        return [
            'type' => $this->type,
            'skill_request_id' => $this->skillRequest->id,
            'skill_id' => $skill->id,
            'skill_title' => $skill->title,
            'message' => match ($this->type) {
                'request_received' =>
                    $this->skillRequest->requester->name .
                    ' sent you a learning request for "' .
                    $skill->title . '".',

                'request_accepted' =>
                    'Your learning request for "' .
                    $skill->title .
                    '" was accepted.',

                'request_rejected' =>
                    'Your learning request for "' .
                    $skill->title .
                    '" was rejected.',

                'request_completed' =>
                    'Your learning request for "' .
                    $skill->title .
                    '" has been marked as completed.',

                default => 'You have a new SkillBridge notification.',
            },
        ];
    }
}