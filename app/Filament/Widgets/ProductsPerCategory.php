<?php

namespace App\Filament\Widgets;

use App\Models\Category;
use Filament\Widgets\ChartWidget;

class ProductsPerCategory extends ChartWidget
{
    protected static ?string $heading = 'Products Per Category';
    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar'; 
    }

    protected function getData(): array
    {
        $categories = Category::withCount('products')->get();

        return [
            'labels' => $categories->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Product Count',
                    'data' => $categories->pluck('products_count')->toArray(),
                    'backgroundColor' => '#4f46e5',
                    'borderColor'=> 'black',
                    'borderWidth'=> '0.5',
                ],
            ],
        ];
    }
}
