<?php

namespace App\Filament\Resources\CustomerResource\Pages;

use App\Filament\Resources\CustomerResource;
use App\Filament\Resources\CustomerResource\RelationManagers\ModerationActionsRelationManager;
use App\Filament\Resources\CustomerResource\RelationManagers\OrdersRelationManager;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

// This is the fix: We extend ViewRecord, which is designed to handle a specific record.
class CustomerHistory extends ViewRecord
{
    protected static string $resource = CustomerResource::class;

    // We no longer need a custom view file with this approach.
    // protected static string $view = '...';

    /**
     * This method defines the info cards at the top of the history page.
     */
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Customer Details')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email'),
                        TextEntry::make('phone'),
                    ])->columns(3),
            ]);
    }

    /**
     * This method tells the page to display the tables below the info cards.
     */
    public function getRelationManagers(): array
    {
        return [
            OrdersRelationManager::class,
            ModerationActionsRelationManager::class,
        ];
    }
}
