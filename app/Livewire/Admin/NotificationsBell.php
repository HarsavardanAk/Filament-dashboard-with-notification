<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Notifications\DatabaseNotification;

class NotificationsBell extends Component
{
    public bool $open = false;

    public function getUnreadCountProperty(): int
    {
        return Auth::user()->unreadNotifications()->count();
    }

    public function getNotificationsProperty()
    {
        return Auth::user()->notifications()->latest()->take(5)->get();
    }

    public function clearNotification(string $id): void
    {
        $notification = DatabaseNotification::find($id);

        if ($notification && $notification->notifiable_id === Auth::id()) {
            $notification->delete();
        }

        $this->dispatch('notificationCleared');
    }

    public function clearAll(): void
    {
        Auth::user()->notifications()->delete();

        $this->dispatch('notificationCleared');
    }

    public function render()
    {
        return view('livewire.admin.notifications-bell');
    }
}
