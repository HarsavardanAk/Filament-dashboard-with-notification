<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewUserRegistered extends Notification implements ShouldQueue
{
    use Queueable;

    public string $userName;

    public function __construct(string $userName)
    {
        $this->userName = $userName;
    }

    public function via($notifiable): array
    {
        return ['database']; // store in DB
    }

    public function toArray($notifiable): array
    {
        return [
            'message' => "A new user has registered: {$this->userName}",
        ];
    }
}
