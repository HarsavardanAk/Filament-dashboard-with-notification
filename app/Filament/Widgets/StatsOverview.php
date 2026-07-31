<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class StatsOverview extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Posts', Post::count())
                ->description('Number of posts in the system')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('success'),

            Card::make('Total Products', Product::count())
                ->description('Number of products available')
                ->descriptionIcon('heroicon-o-shopping-bag')
                ->color('primary'),
        ];
    }
}
