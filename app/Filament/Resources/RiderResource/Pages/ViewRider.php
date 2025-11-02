<?php

namespace App\Filament\Resources\RiderResource\Pages;

use App\Filament\Resources\RiderResource;
use App\Filament\Resources\RiderResource\RelationManagers\RiderDocumentsRelationManager;
use Filament\Actions;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewRider extends ViewRecord
{
    protected static string $resource = RiderResource::class;

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Rider Account')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email'),
                        TextEntry::make('phone'),
                        TextEntry::make('riderProfile.rider_id')->label('Rider ID'),
                    ])->columns(2),
            ]);
    }

    public function getRelationManagers(): array
    {
        return [
            RiderDocumentsRelationManager::class,
        ];
    }
}
