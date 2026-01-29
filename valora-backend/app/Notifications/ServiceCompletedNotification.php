<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\DemandeService;

class ServiceCompletedNotification extends Notification
{
    use Queueable;

    protected $demande;

    public function __construct(DemandeService $demande)
    {
        $this->demande = $demande;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'Service terminé',
            'message' => "Le service '{$this->demande->offreService->titre}' est marqué comme terminé. N'oubliez pas de l'évaluer !",
            'demande_id' => $this->demande->id,
        ];
    }
}
