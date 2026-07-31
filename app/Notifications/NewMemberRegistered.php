<?php

namespace App\Notifications;

use App\Models\Member;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class NewMemberRegistered extends Notification
{
    use Queueable;

    public Member $member;

    public function __construct(Member $member)
    {
        $this->member = $member;
    }

    public function via(object $notifiable): array
    {
        return ['database']; // stored in DB
    }

    public function toDatabase(object $notifiable): DatabaseMessage
    {
        return new DatabaseMessage([
            'message' => 'New member registered: ' . $this->member->name,
            'email'   => $this->member->email,
            'id'      => $this->member->id,
        ]);
    }
}
