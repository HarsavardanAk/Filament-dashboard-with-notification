<?php

namespace App\Providers;
use App\Models\Onboarding;
use App\Observers\OnboardingObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
       Onboarding::observe(OnboardingObserver::class);
    }
}