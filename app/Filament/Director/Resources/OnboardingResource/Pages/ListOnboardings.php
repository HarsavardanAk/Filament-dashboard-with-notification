<?php

namespace App\Filament\director\Resources\OnboardingResource\Pages;

use App\Filament\director\Resources\OnboardingResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListOnboardings extends ListRecords
{
    protected static string $resource = OnboardingResource::class;

    public function getHeader(): View|null
    {
       
        return view('filament.director.widgets.onboarding-status-filter');
    }
}
