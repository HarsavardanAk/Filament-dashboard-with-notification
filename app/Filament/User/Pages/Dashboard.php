<?php

namespace App\Filament\User\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'User Dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    public static function canAccess(): bool
    {
        return auth()->check() && !auth()->user()->is_admin;
    }

    public function getColumns(): int | array
    {
        return 2; // Or return an array like [1, 2, 1] for column spans
    }

    public function getWidgets(): array
    {
        return [
           
        ];
    }
}