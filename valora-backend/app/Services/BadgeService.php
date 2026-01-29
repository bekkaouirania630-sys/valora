<?php

namespace App\Services;

use App\Models\Badge;
use App\Models\PrestataireProfile;
use App\Models\JobHistory;
use Carbon\Carbon;
use App\Notifications\BadgeEarnedNotification;

class BadgeService
{
    public function checkAndAwardBadges(PrestataireProfile $profile)
    {
        // 1. Expert Badge: > 10 completed jobs
        // Assuming JobHistory stores completed jobs for a provider.
        // We need to count matching records.
        $completedJobsCount = JobHistory::where('prestataire_id', $profile->id)->count();
        
        if ($completedJobsCount >= 10) {
            $this->awardBadge($profile, 'Expert');
        }

        // 2. Top Rated Badge: Average Rating >= 4.5
        if ($profile->average_rating >= 4.5) {
            $this->awardBadge($profile, 'Top Rated');
        }

        // 3. Ancien Badge: Member for > 1 year
        if ($profile->created_at->lt(Carbon::now()->subYear())) {
            $this->awardBadge($profile, 'Ancien');
        }
    }

    protected function awardBadge(PrestataireProfile $profile, string $badgeName)
    {
        // Find or Create Badge
        $badge = Badge::firstOrCreate(['nom' => $badgeName], [
            'description' => 'Badge awarded for ' . $badgeName,
            'image' => strtolower(str_replace(' ', '_', $badgeName)) . '.png'
        ]);

        // Attach if not already attached
        if (!$profile->badges()->where('badge_id', $badge->id)->exists()) {
            $profile->badges()->attach($badge->id);
            $profile->user->notify(new BadgeEarnedNotification($badge));
        }
    }
}
