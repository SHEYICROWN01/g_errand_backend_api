<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\User;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    // --- UI & NAVIGATION ---
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Operations';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Order Status & Assignment')
                    ->schema([
                        Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'processing' => 'Processing',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->required(),
                        Select::make('user_id')
                            ->label('Customer')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->required()
                            ->visibleOn('create'),
                        TextInput::make('user.name')
                            ->label('Customer')
                            ->disabled()
                            ->hiddenOn('create'),
                        Select::make('rider_id')
                            ->label('Assigned Rider')
                            ->options(fn(): array => User::where('role', 'rider')->pluck('name', 'id')->all())
                            ->searchable(),
                    ])->columns(3),

                Section::make('Delivery Details')
                    ->schema([
                        Textarea::make('pickup_address')->required()->columnSpanFull(),
                        Textarea::make('delivery_address')->required()->columnSpanFull(),
                    ])->columns(2),

                Section::make('Recipient & Package Information')
                    ->schema([
                        TextInput::make('recipient_name')->required(),
                        TextInput::make('recipient_phone')->tel()->required(),
                        TextInput::make('item_description')->required(),
                        TextInput::make('quantity')->numeric()->required()->default(1),
                        FileUpload::make('package_image_url')
                            ->label('Package Image')
                            ->image()
                            ->disabled(),
                    ])->columns(2),
                
                Section::make('Payment Details')
                    ->schema([
                        TextInput::make('total_amount')->numeric()->prefix('₦')->required(),
                        TextInput::make('payment_by')->label('Paid By')->required(),
                        TextInput::make('payment_method')->label('Payment Method')->required(),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc') // This is the fix
            ->columns([
                TextColumn::make('tracking_id')->label('Tracking ID')->searchable()->sortable(),
                TextColumn::make('user.name')->label('Customer')->searchable()->sortable(),
                TextColumn::make('rider.name')->label('Rider')->searchable()->sortable()->default('Not Assigned'),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })->sortable(),
                TextColumn::make('total_amount')->money('NGN')->sortable(),
                TextColumn::make('created_at')->label('Order Date')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'processing' => 'Processing',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
                SelectFilter::make('rider_id')
                    ->label('Rider')
                    ->relationship('rider', 'name'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
