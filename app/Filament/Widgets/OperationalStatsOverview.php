<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OperationalStatsOverview extends BaseWidget
{
    protected static ?int $sort = 3; // To appear after the financial stats

    protected function getStats(): array
    {
        // --- Average Delivery Time Calculation ---
        $avgDeliveryTimeSeconds = Order::where('status', 'completed')
            ->whereNotNull('completed_at')
            ->select(DB::raw('AVG(EXTRACT(EPOCH FROM (completed_at - created_at))) as avg_time'))
            ->value('avg_time');
        $avgDeliveryTime = $avgDeliveryTimeSeconds ? round($avgDeliveryTimeSeconds / 60) . ' mins' : 'N/A';

        // --- Average Rider Assignment Time Calculation ---
        $avgAssignmentTimeSeconds = Order::whereNotNull('assigned_at')
            ->select(DB::raw('AVG(EXTRACT(EPOCH FROM (assigned_at - created_at))) as avg_time'))
            ->value('avg_time');
        $avgAssignmentTime = $avgAssignmentTimeSeconds ? round($avgAssignmentTimeSeconds / 60) . ' mins' : 'N/A';

        // --- Order Completion Rate Calculation ---
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'completed')->count();
        $completionRate = $totalOrders > 0 ? round(($completedOrders / $totalOrders) * 100) . '%' : '0%';
        
        // --- This is the fix: Count suspended customers instead of cancelled orders ---
        $suspendedCustomers = User::where('role', 'customer')->whereNotNull('disabled_at')->count();

        return [
            Stat::make('Avg. Delivery Time', $avgDeliveryTime)
                ->description('From creation to completion')
                ->descriptionIcon('heroicon-m-clock')
                ->color('primary'),
            Stat::make('Avg. Assignment Time', $avgAssignmentTime)
                ->description('Time to assign a rider')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('primary'),
            Stat::make('Order Completion Rate', $completionRate)
                ->description('Of all orders created')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary'),
            Stat::make('Suspended Customers', $suspendedCustomers)
                ->description('Total customers suspended')
                ->descriptionIcon('heroicon-m-user-minus')
                ->color('danger'),
        ];
    }
}
