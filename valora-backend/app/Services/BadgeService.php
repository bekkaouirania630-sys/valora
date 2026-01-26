<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\Prestataire;

class BadgeService
{
    /**
     * Vérifie et attribue les badges au prestataire
     */
    public function checkAndAwardBadges(Prestataire $prestataire)
    {
        $badges = Badge::all();

        foreach ($badges as $badge) {
            // Conditions pour attribuer le badge
            if (
                $prestataire->jobs_completed_count >= $badge->min_jobs &&
                $prestataire->average_rating >= $badge->min_rating
            ) {
                // Attribution si non déjà présent
                $prestataire->badges()->syncWithoutDetaching([$badge->id]);
            }
        }
    }
}
