<?php

namespace App\Filament\Member\Resources\MemberPostResource\Pages;

use App\Filament\Member\Resources\MemberPostResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMemberPosts extends ListRecords
{
    protected static string $resource = MemberPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
