<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrdersChart extends ChartWidget
{
    protected static ?string $heading = 'Orders Trend (Last 12 Months)';
    protected static ?int $sort = 2;

    protected static ?string $maxHeight = '320px';

    protected function getData(): array
    {
        $data = Order::query()
            ->select(
                DB::raw('COUNT(id) as count'),
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month")
            )
            ->where('created_at', '>=', Carbon::now()->subYear())
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Orders Created',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'borderColor' => 'rgba(59, 130, 246, 1)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => $data->pluck('month')->map(function ($month) {
                return Carbon::createFromFormat('Y-m', $month)->format('M Y');
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'animation' => [
                'duration' => 1500, // Duration in milliseconds (1.5 seconds)
                'easing' => 'easeOutQuart', // Easing function for the animation
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }

    public function getColumnSpan(): int | string | array
    {
        return ['md' => 12, 'lg' => 6];
    }
}