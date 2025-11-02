<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RiderResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Actions\Action;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section as InfolistSection;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class RiderResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Riders';
    protected static ?string $modelLabel = 'Rider';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('roles', function ($query) {
            $query->where('name', 'Rider');
        });
    }

    // The form is now simpler, as verification is handled on the View page.
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Rider Account Information')
                    ->schema([
                        Forms\Components\TextInput::make('name')->required(),
                        Forms\Components\TextInput::make('email')->email()->required(),
                        Forms\Components\TextInput::make('phone')->tel()->required(),
                    ])->columns(2),

                Forms\Components\Section::make('Rider Profile')
                    ->relationship('riderProfile')
                    ->schema([
                        Forms\Components\TextInput::make('vehicle_type')->required(),
                        Forms\Components\TextInput::make('plate_number')->required(),
                        Forms\Components\TextInput::make('license_number')->required(),
                    ])->columns(2),
            ]);
    }

    // The table now shows an overall verification status.
    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('riderProfile.rider_id')->label('Rider ID')->searchable(),
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('riderProfile.verification_status')
                    ->label('Overall Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    // The View page (infolist) is now the heart of the verification process.
    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                InfolistSection::make('Rider Details')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email'),
                        TextEntry::make('phone'),
                        TextEntry::make('riderProfile.rider_id')->label('Rider ID'),
                    ])->columns(2),

                InfolistSection::make('Verification Documents')
                    ->relationship('riderProfile')
                    ->schema([
                        // We create a grid to hold each document's verification component.
                        Grid::make(1)->schema([
                            self::createVerificationEntry('Driver\'s License', 'license'),
                            self::createVerificationEntry('Vehicle Registration', 'vehicle_registration'),
                            self::createVerificationEntry('Rider Passport Photo', 'passport_photo'),
                            self::createVerificationEntry('NIN', 'nin', 'text'),
                            self::createVerificationEntry('BVN', 'bvn', 'text'),
                        ]),
                    ]),
            ]);
    }

    // This is a helper function to avoid repeating code for each document.
    protected static function createVerificationEntry(string $label, string $fieldPrefix, string $type = 'image'): Grid
    {
        return Grid::make(3)
            ->schema([
                // Column 1: The document image or text
                ($type === 'image'
                    ? ImageEntry::make($fieldPrefix . '_image_url')->label($label)
                    : TextEntry::make($fieldPrefix)->label($label)
                ),

                // Column 2: The status badge
                TextEntry::make($fieldPrefix . '_status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),

                // Column 3: The action buttons
                TextEntry::make('')
                    ->label('Actions')
                    ->formatStateUsing(fn () => '') // Empty entry to hold the actions
                    ->columnSpan(1)
                    ->alignEnd()
                    ->registerActions([
                        Action::make('approve_' . $fieldPrefix)
                            ->label('Approve')
                            ->color('success')
                            ->requiresConfirmation()
                            ->action(function ($record) use ($fieldPrefix) {
                                $record->update([$fieldPrefix . '_status' => 'approved']);
                                Notification::make()->title('Document Approved')->success()->send();
                            })
                            ->visible(fn ($record) => $record->{$fieldPrefix . '_status'} !== 'approved'),
                        
                        Action::make('reject_' . $fieldPrefix)
                            ->label('Reject')
                            ->color('danger')
                            ->requiresConfirmation()
                            ->form([
                                Forms\Components\Textarea::make('reason')->required(),
                            ])
                            ->action(function ($record, array $data) use ($fieldPrefix) {
                                $record->update([
                                    $fieldPrefix . '_status' => 'rejected',
                                    $fieldPrefix . '_rejection_reason' => $data['reason'],
                                ]);
                                Notification::make()->title('Document Rejected')->danger()->send();
                            })
                            ->visible(fn ($record) => $record->{$fieldPrefix . '_status'} !== 'rejected'),
                    ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRiders::route('/'),
            'create' => Pages\CreateRider::route('/create'),
            'edit' => Pages\EditRider::route('/{record}/edit'),
            'view' => Pages\ViewRider::route('/{record}'),
        ];
    }
}
