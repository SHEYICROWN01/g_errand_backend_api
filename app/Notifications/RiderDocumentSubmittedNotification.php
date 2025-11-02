<?php

namespace App\Notifications;

use App\Filament\Resources\RiderResource;
use App\Models\User;
use Filament\Notifications\Actions\Action;
use Filament\Notifications\Notification as FilamentNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RiderDocumentSubmittedNotification extends Notification
{
    use Queueable;

    protected $rider;
    protected $documentName;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $rider, string $documentName)
    {
        $this->rider = $rider;
        $this->documentName = $documentName;
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Format the notification for Filament.
     */
    public function toDatabase(object $notifiable): array
    {
        return FilamentNotification::make()
            ->title('Document Submitted for Review')
            ->icon('heroicon-o-document-arrow-up')
            ->body("Rider {$this->rider->name} has submitted their {$this->documentName}.")
            ->actions([
                Action::make('view')
                    ->label('View Rider Documents')
                    ->button()
                    ->url(RiderResource::getUrl('view', ['record' => $this->rider->id])),
            ])
            ->getDatabaseMessage();
    }
}
