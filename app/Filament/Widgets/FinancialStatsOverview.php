<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class FinancialStatsOverview extends BaseWidget
{
    // This will place it right below the main stats overview
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        // Get start/end dates for calculations
        $today = Carbon::today();
        $startOfWeek = Carbon::now()->startOfWeek();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfYear = Carbon::now()->startOfYear();

        // Calculate revenue for different periods
        $revenueToday = Order::where('status', 'completed')->whereDate('completed_at', $today)->sum('total_amount');
        $revenueThisWeek = Order::where('status', 'completed')->where('completed_at', '>=', $startOfWeek)->sum('total_amount');
        $revenueThisMonth = Order::where('status', 'completed')->where('completed_at', '>=', $startOfMonth)->sum('total_amount');
        $revenueThisYear = Order::where('status', 'completed')->where('completed_at', '>=', $startOfYear)->sum('total_amount');

        return [
            Stat::make('Revenue (Today)', '₦' . number_format($revenueToday))
                ->description('Completed orders today')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('success'),
            Stat::make('Revenue (This Week)', '₦' . number_format($revenueThisWeek))
                ->description('Completed orders this week')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
            Stat::make('Revenue (This Month)', '₦' . number_format($revenueThisMonth))
                ->description('Completed orders this month')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('warning'),
            Stat::make('Revenue (This Year)', '₦' . number_format($revenueThisYear))
                ->description('Completed orders this year')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('primary'),
        ];
    }
}
