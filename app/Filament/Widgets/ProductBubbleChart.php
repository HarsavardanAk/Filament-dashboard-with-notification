<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\ChartWidget;

class ProductBubbleChart extends ChartWidget
{
    protected static ?string $heading = 'Product Price Distribution';
    protected static ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bubble';
    }

    protected function getData(): array
    {
        // Fetch latest 10 products (or you can modify this logic)
        $products = Product::select('id', 'price', 'name', 'category_id')->take(10)->get();

        return [
            'datasets' => [
                [
                    'label' => 'Products',
                    'data' => $products->map(function ($product) {
                        return [
                            'x' => (float) $product->price,
                            'y' => $product->id,
                            'r' => 10, // bubble size, you can use stock or random
                        ];
                    }),
                    'backgroundColor' => '#10b981', // green
                ],
            ],
        ];
    }
}
