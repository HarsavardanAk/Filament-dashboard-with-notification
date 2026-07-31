<?php

namespace App\Filament\Member\Resources\MemberPostResource\Pages;

use App\Filament\Member\Resources\MemberPostResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMemberPost extends CreateRecord
{
    protected static string $resource = MemberPostResource::class;
}
