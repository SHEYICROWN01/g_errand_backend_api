<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Revenue (Completed Orders)';
    protected static ?int $sort = 3;
    protected int | string | array $columnSpan = 'full';

    public ?string $filter = '30d';

    protected function getFilters(): ?array
    {
        return [
            '7d' => 'Last 7 days',
            '30d' => 'Last 30 days',
            '90d' => 'Last 90 days',
        ];
    }

    protected function getData(): array
    {
        $days = (int) str_replace('d', '', $this->filter);
        $startDate = Carbon::now()->subDays($days);

        $data = Order::query()
            ->where('status', 'completed')
            ->where('completed_at', '>=', $startDate)
            ->select(
                DB::raw('SUM(total_amount) as total'),
                DB::raw("TO_CHAR(completed_at, 'YYYY-MM-DD') as date")
            )
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
                    'data' => $data->pluck('total')->toArray(),
                    'backgroundColor' => 'rgba(34, 197, 94, 0.7)', // Slightly transparent green
                    'borderColor' => 'rgba(34, 197, 94, 1)',
                    'borderWidth' => 1,
                ],
            ],
            'labels' => $data->pluck('date')->map(function ($date) {
                return Carbon::createFromFormat('Y-m-d', $date)->format('M d');
            })->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'animation' => [
                'x' => [
                    'duration' => 1200,
                    'from' => 0,
                    'easing' => 'easeOutQuart',
                ],
                'y' => [
                    'duration' => 1200,
                    'from' => 0,
                    'easing' => 'easeOutQuart',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                    'grid' => [
                        'display' => false,
                    ],
                ],
                'x' => [
                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}