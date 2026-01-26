<?php

namespace App\Observers;

use App\Models\DemandeService;
use App\Models\JobHistory;
use App\Services\BadgeService;

class DemandeServiceObserver
{
    protected $badgeService;

    public function __construct(BadgeService $badgeService)
    {
        $this->badgeService = $badgeService;
    }

    /**
     * Triggered when a DemandeService is updated
     */
    public function updated(DemandeService $demande)
    {
        if ($demande->status === 'terminee' && $demande->getOriginal('status') !== 'terminee') {
            $offre = $demande->offreService;

            // Créer l’historique
            JobHistory::create([
                'client_id' => $demande->client_id,
                'prestataire_id' => $offre->prestataire_id,
                'demande_service_id' => $demande->id,
                'completed_at' => now(),
            ]);

            // Vérifier et attribuer badges
            $this->badgeService->checkAndAwardBadges($offre->prestataire);
        }
    }
}
