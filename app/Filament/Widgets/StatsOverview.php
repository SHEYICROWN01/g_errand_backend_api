<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();
        $ordersThisWeek = Order::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
        $ordersLastWeek = Order::whereBetween('created_at', [clone $startOfWeek->subWeek(), clone $endOfWeek->subWeek()])->count();

        $ordersPercentageChange = 0;
        if ($ordersLastWeek > 0) {
            $ordersPercentageChange = (($ordersThisWeek - $ordersLastWeek) / $ordersLastWeek) * 100;
        }

        return [
            Stat::make('Total Revenue', '₦' . number_format(Order::where('status', 'completed')->sum('total_amount')))
                ->description('All-time completed orders')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart([7, 3, 10, 5, 15, 8, 20])
                ->color('success'),

            Stat::make('New Orders This Week', $ordersThisWeek)
                ->description(sprintf('%d%% vs last week', $ordersPercentageChange))
                ->descriptionIcon($ordersPercentageChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($ordersPercentageChange >= 0 ? 'success' : 'danger'),

            Stat::make('Total Customers', User::where('role', 'customer')->count())
                ->description('Total registered customers')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            
            Stat::make('Total Riders', User::where('role', 'rider')->count())
                ->description('Total active riders')
                ->descriptionIcon('heroicon-m-truck')
                ->color('warning'),
        ];
    }

    /**
     * This method forces the widget to span the entire width of the dashboard.
     */
    public function getColumnSpan(): int | string | array
    {
        return 'full';
    }
}
