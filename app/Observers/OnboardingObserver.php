<?php

namespace App\Observers;

use App\Models\Onboarding;
use App\Notifications\OnboardingRejected;
use App\Notifications\OnboardingRejectedByManager;
use App\Notifications\OnboardingRejectedByDirector;

class OnboardingObserver
{
    public function updating(Onboarding $onboarding)
    {
        // Get the original status before update
        $originalStatus = $onboarding->getOriginal('status');
        
        // Check if the status is being changed to rejected_hr (HR rejection)
        if ($onboarding->isDirty('status') && $onboarding->status === 'rejected_hr') {
            // Get the rejection reason
            $reason = $onboarding->rejection_reason ?? 'No reason provided';
            
            // Send rejection notification to the member
            if ($onboarding->member) {
                $onboarding->member->notify(new OnboardingRejected($reason));
            }
        }

        // Check if the status is being changed to rejected from pending_manager (Manager rejection)
        if ($onboarding->isDirty('status') && $onboarding->status === 'rejected' && $originalStatus === 'pending_manager') {
            // Get the rejection reason
            $reason = $onboarding->rejection_reason ?? 'No reason provided';
            
            // Send rejection notification to the member
            if ($onboarding->member) {
                $onboarding->member->notify(new OnboardingRejectedByManager($reason));
            }
        }

        // Check if the status is being changed to rejected from pending_director (Director rejection)
        if ($onboarding->isDirty('status') && $onboarding->status === 'rejected' && $originalStatus === 'pending_director') {
            // Get the rejection reason
            $reason = $onboarding->rejection_reason ?? 'No reason provided';
            
            // Send rejection notification to the member
            if ($onboarding->member) {
                $onboarding->member->notify(new OnboardingRejectedByDirector($reason));
            }
        }
    }
}