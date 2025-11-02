<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ModerationActionsRelationManager extends RelationManager
{
    protected static string $relationship = 'moderationActions';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // We don't need a form here
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('action')
            ->heading('Moderation History')
            ->columns([
                TextColumn::make('action')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'suspend' => 'danger',
                        'enable' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('reason')->wrap(),
                TextColumn::make('admin.name')->label('Performed By'),
                TextColumn::make('created_at')->label('Date')->dateTime(),
            ])
            ->filters([
                //
            ])
            ->headerActions([])
            ->actions([])
            ->bulkActions([]);
    }
}
