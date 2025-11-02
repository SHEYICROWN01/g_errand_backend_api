<?php

namespace App\Notifications;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    protected $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * This method formats the data specifically for Filament.
     */
    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('New Request Received!') // Changed title for consistency
            ->icon('heroicon-o-shopping-bag')
            ->body("A new request (#{$this->order->id}) has been placed by {$this->order->user->name}.")
            ->actions([
                // This is the fix: Changed the label to 'View Request'
                Action::make('view')
                    ->label('View Request')
                    ->button()
                    ->url(OrderResource::getUrl('view', ['record' => $this->order->id])),
                
                Action::make('markAsRead')
                    ->label('Mark as read')
                    ->markAsRead(),
            ])
            ->getDatabaseMessage();
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            // This is a fallback and not used by Filament's main UI
        ];
    }
}
