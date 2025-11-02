<?php

namespace App\Filament\Resources\RiderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DeliveriesRelationManager extends RelationManager
{
    protected static string $relationship = 'deliveries';

    protected static ?string $recordTitleAttribute = 'status';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // We don't need a form here, as we're just viewing the history.
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Delivery History')
            ->columns([
                TextColumn::make('id')->label('Order ID'),
                TextColumn::make('user.name')->label('Customer'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('total_amount')->money('NGN'),
                TextColumn::make('created_at')->label('Order Date')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // Tables\Actions\CreateAction::make(), // We don't want to create orders from here
            ])
            ->actions([
                // We can add a "View Order" button here later
            ])
            ->bulkActions([
                //
            ]);
    }
}
