<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\DemandeService;

class ServiceAcceptedNotification extends Notification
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
        $providerName = $this->demande->offreService->prestataire->user->name ?? 'Prestataire';
        return [
            'type' => 'Demande acceptée',
            'message' => "Votre demande de service pour '{$this->demande->offreService->titre}' a été acceptée par {$providerName}.",
            'demande_id' => $this->demande->id,
        ];
    }
}
