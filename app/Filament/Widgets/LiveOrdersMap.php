<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\Widget;

class LiveOrdersMap extends Widget
{
    protected static string $view = 'filament.widgets.live-orders-map';

    protected int | string | array $columnSpan = 'full';
    
    protected static ?int $sort = 4; // Adjust sort order as needed

    public array $activeOrders = [];

    public function mount(): void
    {
        $this->activeOrders = Order::whereIn('status', ['pending', 'processing'])
            ->with('user') // Eager load the customer relationship
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'customer' => $order->user->name,
                'address' => $order->delivery_address,
            ])
            ->all();
    }
}
