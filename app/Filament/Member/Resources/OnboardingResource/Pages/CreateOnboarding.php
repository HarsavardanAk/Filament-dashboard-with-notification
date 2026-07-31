<?php

namespace App\Filament\Member\Resources\OnboardingResource\Pages;

use App\Filament\Member\Resources\OnboardingResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOnboarding extends CreateRecord
{
    protected static string $resource = OnboardingResource::class;
protected function mutateFormDataBeforeCreate(array $data): array
{
    $data['member_id'] = auth()->id();
    // status stays default 'pending_hr'
    return $data;
}
}
