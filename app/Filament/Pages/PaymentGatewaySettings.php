<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class PaymentGatewaySettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static string $view = 'filament.pages.payment-gateway-settings';
    protected static ?string $navigationLabel = 'Payment Gateway';
    protected static ?string $title = 'Payment Gateway Settings';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 11; // To appear after Fare Configuration

    public ?array $data = [];

    public function mount(): void
    {
        // Load the Paystack settings from the database
        $this->form->fill(
            Setting::whereIn('key', ['paystack_public_key', 'paystack_secret_key', 'paystack_enabled'])
                ->pluck('value', 'key')
                ->toArray()
        );
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Paystack Configuration')
                    ->description('Manage your Paystack integration settings.')
                    ->schema([
                        Toggle::make('paystack_enabled')
                            ->label('Enable Paystack Payments')
                            ->default(true),
                        TextInput::make('paystack_public_key')
                            ->label('Public Key')
                            ->required(),
                        TextInput::make('paystack_secret_key')
                            ->label('Secret Key')
                            ->password() // This hides the value for security
                            ->required(),
                    ])
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save changes')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }
}
