<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SoutenanceProgrammeeNotification extends Notification
{
    use Queueable;

    public $memoire;
    public $soutenance;

    public function __construct($memoire, $soutenance)
    {
        $this->memoire = $memoire;
        $this->soutenance = $soutenance;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'message' => 'Votre soutenance a été programmée',
            'memoire_id' => $this->memoire->id,
            'date_heure' => $this->soutenance->date_heure,
            'salle_id' => $this->soutenance->salle_id,
        ];
    }
}