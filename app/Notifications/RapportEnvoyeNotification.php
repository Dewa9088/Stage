<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RapportEnvoyeNotification extends Notification
{
    use Queueable;

    public function __construct(public $rapport) {}

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Nouveau rapport envoyé',
            'message' => 'Votre stagiaire a envoyé un nouveau rapport.',
            'rapport_id' => $this->rapport->id,
        ];
    }
}
