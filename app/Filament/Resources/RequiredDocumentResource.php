<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RequiredDocumentResource\Pages;
use App\Models\RequiredDocument;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RequiredDocumentResource extends Resource
{
    protected static ?string $model = RequiredDocument::class;

    // --- UI & NAVIGATION ---
    protected static ?string $navigationIcon = 'heroicon-o-document-check';
    protected static ?string $navigationLabel = 'Required Documents';
    protected static ?string $modelLabel = 'Required Document';
    protected static ?string $navigationGroup = 'System';
    protected static ?int $navigationSort = 4; // To appear after Permissions

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->label('Document Name')
                            ->helperText('e.g., "Driver\'s License", "NIN", "Rider Passport Photo"')
                            ->required()
                            ->maxLength(255),
                        Select::make('type')
                            ->options([
                                'image' => 'Image (File Upload)',
                                'text' => 'Text',
                                'number' => 'Number',
                            ])
                            ->required(),
                        Toggle::make('is_required')
                            ->label('Is this document required for verification?')
                            ->default(true),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('type')->badge(),
                IconColumn::make('is_required')
                    ->label('Required')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRequiredDocuments::route('/'),
            'create' => Pages\CreateRequiredDocument::route('/create'),
            'edit' => Pages\EditRequiredDocument::route('/{record}/edit'),
        ];
    }
}
