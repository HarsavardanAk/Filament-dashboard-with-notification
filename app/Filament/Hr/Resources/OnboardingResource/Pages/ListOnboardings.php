<?php

namespace App\Filament\Hr\Resources\OnboardingResource\Pages;

use App\Filament\Hr\Resources\OnboardingResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListOnboardings extends ListRecords
{
    protected static string $resource = OnboardingResource::class;

    public function getHeader(): View|null
    {
       
        return view('filament.hr.widgets.onboarding-status-filter');
    }
}
