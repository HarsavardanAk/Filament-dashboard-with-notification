<?php

namespace App\Notifications;

use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OnboardingRejectedByDirector extends Notification
{
    use Queueable;

    public $reason;

    public function __construct(string $reason = null)
    {
        $this->reason = $reason;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        $message = "Your onboarding application has been rejected by Director.";
        
        if ($this->reason) {
            $message .= " Reason: {$this->reason}";
        }

        return FilamentNotification::make()
            ->title('Onboarding Application Rejected by Director')
            ->body($message)
            ->icon('heroicon-o-x-circle')
            ->iconColor('danger')
            ->getDatabaseMessage();
    }
}