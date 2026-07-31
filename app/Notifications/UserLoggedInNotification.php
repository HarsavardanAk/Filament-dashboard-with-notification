<?php

namespace App\Notifications;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class UserLoggedInNotification extends Notification
{
    use Queueable;

    public $member;

    public function __construct($member)
    {
        $this->member = $member;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        // Use Filament's notification format
        return FilamentNotification::make()
            ->title('New Member Registration')
            ->body("{$this->member->name} ({$this->member->email}) just registered.")
            ->icon('heroicon-o-user-plus')
            ->iconColor('success')
            ->getDatabaseMessage();
    }
}