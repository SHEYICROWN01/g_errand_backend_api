<?php

namespace App\Filament\Resources\RiderResource\Pages;

use App\Filament\Resources\RiderResource;
use App\Filament\Resources\RiderResource\RelationManagers\DeliveriesRelationManager;
use App\Filament\Resources\RiderResource\RelationManagers\ModerationActionsRelationManager;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class RiderHistory extends ViewRecord
{
    protected static string $resource = RiderResource::class;

    /**
     * This method defines the info cards at the top of the page.
     */
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Rider Details')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email'),
                        TextEntry::make('riderProfile.vehicle_type')->label('Vehicle'),
                    ])->columns(3),
            ]);
    }

    /**
     * This method tells the page to display the tables.
     */
    public function getRelationManagers(): array
    {
        return [
            DeliveriesRelationManager::class,
            ModerationActionsRelationManager::class, // <-- Added the new history table
        ];
    }
}
