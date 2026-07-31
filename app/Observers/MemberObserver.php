<?php

namespace App\Observers;

use App\Models\Member;
use App\Notifications\UserLoggedInNotification;
use App\Models\User;

class MemberObserver
{
    public function created(Member $member)
    {
        // Check if the request is coming from the registration form
        // to avoid duplicate notifications
        $isRegistrationRequest = request()->is('member/register') || 
                                request()->is('admin/register') ||
                                (request()->route() && request()->route()->getName() === 'filament.member.auth.register');
        
        if ($isRegistrationRequest) {
            // Skip notification - it will be handled by the registration process
            return;
        }
        
        // For other creation contexts (like admin creating a member)
        $this->sendNotification($member);
    }

    protected function sendNotification(Member $member)
    {
        // Get all admin users
        $admins = User::where('is_admin', true)->get();
        
        // Send notification to each admin
        foreach ($admins as $admin) {
            $admin->notify(new UserLoggedInNotification($member));
        }
    }
}