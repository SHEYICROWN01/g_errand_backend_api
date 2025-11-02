<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class OrderStatusPieChart extends ChartWidget
{
    protected static ?string $heading = 'Order Status Distribution';
    protected static ?int $sort = 2;

    protected static ?string $maxHeight = '250px';

    protected function getData(): array
    {
        $data = Order::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'label' => 'Order Statuses',
                    'data' => $data->values()->toArray(),
                    'backgroundColor' => [
                        '#FFC107', // Pending (Amber)
                        '#3B82F6', // Processing (Blue)
                        '#22C55E', // Completed (Green)
                        '#EF4444', // Cancelled (Red)
                    ],
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => $data->keys()->map(fn ($status) => ucfirst($status))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'animation' => [
                'animateRotate' => true,
                'animateScale' => true,
                'duration' => 1200, // Overall animation duration
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'right',
                ],
            ],
        ];
    }

    public function getColumnSpan(): int | string | array
    {
        return ['md' => 12, 'lg' => 6];
    }
}