<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\User;

class NewMessageNotification extends Notification
{
    use Queueable;

    protected $messageContent;
    protected $senderName;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $messageContent, string $senderName)
    {
        $this->messageContent = $messageContent;
        $this->senderName = $senderName;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Nouveau message de ' . $this->senderName,
            'content_preview' => substr($this->messageContent, 0, 50) . '...',
            'sender_name' => $this->senderName,
        ];
    }
}
