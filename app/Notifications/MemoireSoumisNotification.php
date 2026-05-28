<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class MemoireSoumisNotification extends Notification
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
            'type' => 'depot',

            'icon' => 'upload',

            'titre' => 'Nouveau mémoire soumis',

            'message' =>
                $this->memoire->etudiant->name .
                ' a soumis son mémoire : "' .
                $this->memoire->titre .
                '"'
        ];
    }
}