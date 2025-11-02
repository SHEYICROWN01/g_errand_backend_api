<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class UserRegistrationChart extends ChartWidget
{
    protected static ?string $heading = 'User Registration Trends (Last 12 Months)';
    protected static ?int $sort = 5;
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $startDate = Carbon::now()->subYear();

        // Get new customers per month
        $customersData = User::query()
            ->where('role', 'customer')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('COUNT(id) as count'),
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->pluck('count', 'month');

        // Get new riders per month
        $ridersData = User::query()
            ->where('role', 'rider')
            ->where('created_at', '>=', $startDate)
            ->select(
                DB::raw('COUNT(id) as count'),
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month")
            )
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->pluck('count', 'month');

        // Prepare the data for the chart
        $labels = [];
        $customerCounts = [];
        $riderCounts = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthKey = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $customerCounts[] = $customersData[$monthKey] ?? 0;
            $riderCounts[] = $ridersData[$monthKey] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'New Customers',
                    'data' => $customerCounts,
                    'borderColor' => '#3B82F6', // Blue
                    'tension' => 0.3,
                ],
                [
                    'label' => 'New Riders',
                    'data' => $riderCounts,
                    'borderColor' => '#F59E0B', // Amber
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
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
                'x' => [
                    'type' => 'number',
                    'from' => 'left',
                    'duration' => 1500,
                    'easing' => 'linear',
                ],
                'y' => [
                    'type' => 'number',
                    'from' => 'bottom',
                    'duration' => 1500,
                    'easing' => 'linear',
                ],
            ],
            'scales' => [
                'y' => [
                    'beginAtZero' => true,
                ],
            ],
        ];
    }
}