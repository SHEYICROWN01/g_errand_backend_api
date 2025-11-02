<?php

namespace App\Filament\Resources\RiderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class RiderDocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'riderDocuments';

    public function getRelationshipQuery(): Builder
    {
        return parent::getRelationshipQuery()
            ->with('requiredDocument');
    }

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
            ->recordTitleAttribute('status')
            ->heading('Submitted Documents')
            ->columns([
                TextColumn::make('requiredDocument.name')->label('Document'),
                
                // --- This is the definitive fix: We are using the stable "smart column" approach ---
                TextColumn::make('value')
                    ->label('Submitted Document')
                    ->formatStateUsing(function ($record, $state): HtmlString {
                        if (!$record->requiredDocument) {
                            return new HtmlString('<i>Orphaned Data</i>');
                        }

                        if ($record->requiredDocument->type === 'image') {
                            return new HtmlString("<img src='{$state}' width='100' height='100' style='object-fit: cover; border-radius: 8px;'/>");
                        }

                        return new HtmlString(e($state));
                    }),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('rejection_reason')->label('Rejection Reason')->wrap(),
            ])
            ->filters([
                //
            ])
            ->headerActions([])
            ->actions([
                // --- This is the new, more robust way to view the image ---
                Action::make('view_image')
                    ->label('View Full Image')
                    ->icon('heroicon-o-eye')
                    ->modalContent(fn ($record) => new HtmlString("<img src='{$record->value}' class='w-full' />"))
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->visible(fn ($record): bool => $record->requiredDocument?->type === 'image'),

                Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-s-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->action(fn ($record) => $record->update(['status' => 'approved', 'rejection_reason' => null]))
                    ->visible(fn ($record): bool => $record->status !== 'approved'),
                Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-s-x-circle')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->form([
                        Textarea::make('rejection_reason')->required(),
                    ])
                    ->action(fn ($record, array $data) => $record->update([
                        'status' => 'rejected',
                        'rejection_reason' => $data['rejection_reason'],
                    ]))
                    ->visible(fn ($record): bool => $record->status !== 'rejected'),
            ])
            ->bulkActions([]);
    }
}
