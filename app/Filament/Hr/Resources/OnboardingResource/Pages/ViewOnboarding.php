<?php

namespace App\Filament\Hr\Resources\OnboardingResource\Pages;

use App\Filament\Hr\Resources\OnboardingResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewOnboarding extends ViewRecord
{
    protected static string $resource = OnboardingResource::class;

    protected function getHeaderActions(): array
    {
        return [
           
            Actions\Action::make('cancel')
                ->label('Cancel')
                ->color('gray')
                ->url($this->getResource()::getUrl('index')), // go back to list
        ];
    }
}
