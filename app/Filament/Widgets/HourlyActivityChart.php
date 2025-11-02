<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class HourlyActivityChart extends ChartWidget
{
    protected static ?string $heading = 'Orders by Hour of Day';
    protected static ?int $sort = 6; // To appear near the bottom
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $data = Order::query()
            ->select(
                DB::raw('COUNT(id) as count'),
                // This extracts the hour (0-23) from the created_at timestamp for PostgreSQL
                DB::raw('EXTRACT(HOUR FROM created_at) as hour')
            )
            ->groupBy('hour')
            ->orderBy('hour')
            ->pluck('count', 'hour')
            ->all();

        // Prepare a full 24-hour data array, filling missing hours with 0
        $chartData = [];
        for ($i = 0; $i < 24; $i++) {
            $chartData[] = $data[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $chartData,
                    'backgroundColor' => '#3B82F6', // A beautiful, vibrant blue
                    'borderColor' => '#1D4ED8',
                ],
            ],
            'labels' => [
                '12 AM', '1 AM', '2 AM', '3 AM', '4 AM', '5 AM', '6 AM', '7 AM', '8 AM', '9 AM', '10 AM', '11 AM',
                '12 PM', '1 PM', '2 PM', '3 PM', '4 PM', '5 PM', '6 PM', '7 PM', '8 PM', '9 PM', '10 PM', '11 PM'
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
