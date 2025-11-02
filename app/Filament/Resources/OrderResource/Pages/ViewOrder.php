<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\ViewEntry;
use Illuminate\Support\Facades\Auth;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    // This is the fix: This method runs every time the page loads.
    public function mount(int | string $record): void
    {
        parent::mount($record);

        // Check if a notification ID was passed in the URL
        if (request()->has('notification_id')) {
            $notificationId = request()->get('notification_id');
            $notification = Auth::user()->unreadNotifications()->where('id', $notificationId)->first();

            // If we found the notification, mark it as read
            if ($notification) {
                $notification->markAsRead();
            }
        }
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Grid::make(3)->schema([
                    Section::make('Order & Customer')
                        ->schema([
                            TextEntry::make('tracking_id')->label('Order ID'),
                            TextEntry::make('user.name')->label('Customer Name'),
                            TextEntry::make('user.email')->label('Customer Email'),
                        ])->columnSpan(1),

                    Section::make('Status & Assignment')
                        ->schema([
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn (string $state): string => match ($state) {
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'completed' => 'success',
                                    'cancelled' => 'danger',
                                    default => 'gray',
                                }),
                            TextEntry::make('rider.name')->label('Assigned Rider')
                                ->default('Not Assigned'),
                            TextEntry::make('created_at')->label('Order Date')->dateTime(),
                        ])->columnSpan(1),

                    Section::make('Payment')
                        ->schema([
                            TextEntry::make('total_amount')->money('NGN'),
                            TextEntry::make('payment_by')->label('Paid By'),
                            TextEntry::make('payment_method')->label('Method'),
                        ])->columnSpan(1),
                ]),

                Section::make('Delivery & Package Details')
                    ->schema([
                        Grid::make(2)->schema([
                            Section::make()
                                ->schema([
                                    TextEntry::make('pickup_address'),
                                    TextEntry::make('delivery_address'),
                                    TextEntry::make('recipient_name'),
                                    TextEntry::make('recipient_phone'),
                                ])->columnSpan(1),
                            
                            Section::make()
                                ->schema([
                                    TextEntry::make('item_description'),
                                    TextEntry::make('quantity'),
                                    ImageEntry::make('package_image_url')
                                        ->label('Package Image')
                                        ->width(150)
                                        ->height(150),
                                ])->columnSpan(1),
                        ]),
                    ]),
                
                Section::make('Delivery Route')
                    ->schema([
                        ViewEntry::make('map')
                            ->view('filament.infolists.components.map-entry')
                            ->viewData([
                                'pickupAddress' => $this->record->pickup_address,
                                'deliveryAddress' => $this->record->delivery_address,
                            ])
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
