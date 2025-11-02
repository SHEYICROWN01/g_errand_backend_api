<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\LatestOrders;
use App\Filament\Widgets\LiveOrdersMap;
use App\Filament\Widgets\OrdersChart;
use App\Filament\Widgets\OrderStatusPieChart;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\RiderLeaderboard;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\FinancialStatsOverview;
use App\Filament\Widgets\OperationalStatsOverview;
use App\Filament\Widgets\UserRegistrationChart;
use App\Filament\Widgets\CancellationStatsOverview;
use App\Filament\Widgets\HourlyActivityChart; // <-- Import the new chart
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    /**
     * Get the widgets that are displayed on the dashboard.
     */
    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
            FinancialStatsOverview::class,
            OperationalStatsOverview::class,
            CancellationStatsOverview::class,
            OrdersChart::class,
            OrderStatusPieChart::class,
            RevenueChart::class,
            // LiveOrdersMap::class, // Commented out for now
            UserRegistrationChart::class,
            HourlyActivityChart::class, // <-- Added the new chart
            RiderLeaderboard::class,
            LatestOrders::class,
        ];
    }

    /**
     * Get the number of columns to display for widgets.
     */
    public function getColumns(): int | string | array
    {
        return 12;
    }
}
