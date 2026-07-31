<?php
namespace App\Filament\Resources\PostResource\Widgets;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use App\Models\Post;

class PostWidget extends StatsOverviewWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Categories', Post::count())
                ->description('All category listed')
                ->descriptionIcon('heroicon-o-cube')
                ->color('success')
                ->chart([3, 5, 8, 6, 9, 4])
                ->icon('heroicon-o-shopping-bag'),
        ];
    }
}
