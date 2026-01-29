<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Badge;

class BadgeEarnedNotification extends Notification
{
    use Queueable;

    protected $badge;

    public function __construct(Badge $badge)
    {
        $this->badge = $badge;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'type' => 'Nouveau Badge',
            'message' => "Félicitations ! Vous avez obtenu le badge {$this->badge->nom}.",
            'badge_id' => $this->badge->id,
        ];
    }
}
