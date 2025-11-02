<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FareConfiguration extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';
    // This is the new view file we just renamed
    protected static string $view = 'filament.pages.fare-configuration';
    protected static ?string $navigationLabel = 'Fare Configuration';
    protected static ?string $title = 'Fare Configuration';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(
            Setting::all()->pluck('value', 'key')->toArray()
        );
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Base Rates')
                    ->description('These are the core values for calculating a delivery fare.')
                    ->schema([
                        TextInput::make('minimum_fare')->numeric()->prefix('₦')->required(),
                        TextInput::make('booking_fee')->numeric()->prefix('₦')->required(),
                        TextInput::make('base_fare')->numeric()->prefix('₦')->required(),
                        TextInput::make('price_per_km')->numeric()->prefix('₦')->required(),
                        TextInput::make('price_per_minute')->numeric()->prefix('₦')->required(),
                    ])->columns(2),

                Section::make('Vehicle Multipliers')
                    ->description('Adjust pricing based on vehicle type.')
                    ->schema([
                        TextInput::make('bicycle_multiplier')
                            ->numeric()
                            ->helperText('e.g., 0.8 for 80% of the standard rate.'),
                    ]),

                Section::make('Surge Pricing Multipliers')
                    ->description('Automatically increase prices during peak hours.')
                    ->schema([
                        TextInput::make('surge_morning_rush')
                            ->label('Morning Rush (7am - 10am)')
                            ->numeric()
                            ->helperText('e.g., 1.75 for a 75% surge.'),
                        TextInput::make('surge_evening_rush')
                            ->label('Evening Rush (4pm - 7pm)')
                            ->numeric()
                            ->helperText('e.g., 1.5 for a 50% surge.'),
                        TextInput::make('surge_late_night')
                            ->label('Late Night (After 10pm)')
                            ->numeric()
                            ->helperText('e.g., 1.25 for a 25% surge.'),
                    ])->columns(3),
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
