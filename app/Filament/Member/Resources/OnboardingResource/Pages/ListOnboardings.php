<?php

namespace App\Filament\Member\Resources\OnboardingResource\Pages;

use App\Filament\Member\Resources\OnboardingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListOnboardings extends ListRecords
{
    protected static string $resource = OnboardingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
