<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;

class RiderLeaderboard extends BaseWidget
{
    protected static ?int $sort = 4; // To appear at the bottom
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Top Riders (Completed Deliveries)';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()
                    ->where('role', 'rider')
                    // This counts the number of completed orders for each rider
                    ->withCount(['deliveries' => function (Builder $query) {
                        $query->where('status', 'completed');
                    }])
                    // Order by the count of completed deliveries
                    ->orderBy('deliveries_count', 'desc')
                    ->limit(10)
            )
            ->columns([
                TextColumn::make('name')
                    ->label('Rider Name'),
                TextColumn::make('riderProfile.vehicle_type')
                    ->label('Vehicle'),
                TextColumn::make('deliveries_count')
                    ->label('Completed Deliveries')
                    ->sortable(),
            ])
            ->paginated(false);
    }
}
