<?php

namespace App\Filament\Manager\Resources\OnboardingResource\Pages;

use App\Filament\Manager\Resources\OnboardingResource;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\View\View;

class ListOnboardings extends ListRecords
{
    protected static string $resource = OnboardingResource::class;

    public function getHeader(): View|null
    {
        return view('filament.manager.widgets.onboarding-status-filter');
    }
}
