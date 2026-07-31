<?php

namespace App\Filament\Member\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $navigationIcon = 'heroicon-o-home';
    protected static ?string $title = 'Member Dashboard';
    protected static ?string $navigationLabel = 'Dashboard';

    public function getColumns(): int|array  // Changed to public
    {
        return 2; // Or your preferred layout
    }

    public function getWidgets(): array  // Changed to public
    {
        return [
           
        ];
    }
}