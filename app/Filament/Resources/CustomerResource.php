<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\ModerationAction;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerResource extends Resource
{
    protected static ?string $model = User::class;

    // --- UI & NAVIGATION ---
    protected static ?string $navigationIcon = 'heroicon-o-user';
    protected static ?string $navigationLabel = 'Customers';
    protected static ?string $modelLabel = 'Customer';
    protected static ?string $navigationGroup = 'User Management';
    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereHas('roles', function ($query) {
            $query->where('name', 'Customer');
        });
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Customer Account Information')
                    ->schema([
                        TextInput::make('name')->required()->maxLength(255),
                        TextInput::make('email')->email()->required()->maxLength(255),
                        TextInput::make('phone')->tel()->required(),
                        TextInput::make('password')
                            ->password()
                            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (string $context): bool => $context === 'create')
                            ->maxLength(255),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('phone')->searchable(),
                IconColumn::make('disabled_at')
                    ->label('Status')
                    ->boolean()
                    ->trueIcon('heroicon-o-x-circle')
                    ->falseIcon('heroicon-o-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->getStateUsing(fn (User $record): bool => !is_null($record->disabled_at)),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
                Action::make('history')
                    ->label('History')
                    ->icon('heroicon-o-clock')
                    ->url(fn (User $record): string => static::getUrl('history', ['record' => $record])),
                Tables\Actions\ActionGroup::make([
                    Action::make('suspend')
                        ->label(fn (User $record): string => is_null($record->disabled_at) ? 'Suspend Account' : 'Enable Account')
                        ->icon('heroicon-s-no-symbol')
                        ->color(fn (User $record): string => is_null($record->disabled_at) ? 'danger' : 'success')
                        ->requiresConfirmation()
                        ->form([
                            Textarea::make('reason')
                                ->label('Reason for Suspension')
                                ->required()
                                ->visible(fn (User $record): bool => is_null($record->disabled_at)),
                            Textarea::make('reason')
                                ->label('Reason for Enabling')
                                ->required()
                                ->visible(fn (User $record): bool => !is_null($record->disabled_at)),
                        ])
                        ->action(function (User $record, array $data) {
                            $actionType = is_null($record->disabled_at) ? 'suspend' : 'enable';
                            
                            $record->disabled_at = is_null($record->disabled_at) ? now() : null;
                            $record->save();

                            ModerationAction::create([
                                'user_id' => $record->id,
                                'admin_id' => Auth::id(),
                                'action' => $actionType,
                                'reason' => $data['reason'],
                            ]);
                        }),
                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\OrdersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
            'view' => Pages\ViewCustomer::route('/{record}'),
            'history' => Pages\CustomerHistory::route('/{record}/history'),
        ];
    }
}
