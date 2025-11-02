<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CancellationStatsOverview extends BaseWidget
{
    protected static ?int $sort = 4; // To appear after the operational stats

    protected function getStats(): array
    {
        // --- Cancellation Rate Calculation ---
        $totalOrders = Order::count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $cancellationRate = $totalOrders > 0 ? round(($cancelledOrders / $totalOrders) * 100) . '%' : '0%';

        // --- Revenue Lost Calculation ---
        $revenueLost = Order::where('status', 'cancelled')->sum('total_amount');

        // --- This is the fix: Count suspended riders ---
        $suspendedRiders = User::whereHas('roles', function ($query) {
                $query->where('name', 'Rider');
            })
            ->whereNotNull('disabled_at')
            ->count();

        return [
            Stat::make('Total Cancelled Orders', $cancelledOrders)
                ->description('All-time cancelled orders')
                ->descriptionIcon('heroicon-m-receipt-refund')
                ->color('danger'),
            Stat::make('Cancellation Rate', $cancellationRate)
                ->description('Percentage of all orders')
                ->descriptionIcon('heroicon-m-chart-pie')
                ->color('danger'),
            Stat::make('Estimated Revenue Lost', '₦' . number_format($revenueLost))
                ->description('From cancelled orders')
                ->descriptionIcon('heroicon-m-arrow-trending-down')
                ->color('danger'),
            // This is the new stat card
            Stat::make('Suspended Riders', $suspendedRiders)
                ->description('Riders currently suspended')
                ->descriptionIcon('heroicon-m-no-symbol')
                ->color('danger'),
        ];
    }
}
