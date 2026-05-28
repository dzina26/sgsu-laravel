<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MemoireValideNotification extends Notification
{
    use Queueable;

    protected $memoire;

    public function __construct($memoire)
    {
        $this->memoire = $memoire;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => 'validation',

            'icon' => 'check',

            'titre' => 'Mémoire validé',

            'message' =>
                'Votre mémoire "' .
                $this->memoire->titre .
                '" a été validé.'
        ];
    }
}