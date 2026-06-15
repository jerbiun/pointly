<?php

namespace App\Filament\Resources\LocalPaymentMethods;

use App\Enums\LocalPaymentMethod;
use App\Filament\Resources\LocalPaymentMethods\Pages\EditLocalPaymentMethod;
use App\Filament\Resources\LocalPaymentMethods\Pages\ListLocalPaymentMethods;
use App\Models\LocalPaymentMethodConfig;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LocalPaymentMethodResource extends Resource
{
    protected static ?string $model = LocalPaymentMethodConfig::class;

    protected static BackedEnum|string|null $navigationIcon = 'phosphor-wallet-duotone';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Paiements locaux';

    protected static ?string $modelLabel = 'Méthode de paiement';

    protected static ?string $pluralModelLabel = 'Méthodes de paiement';

    protected static string|\UnitEnum|null $navigationGroup = 'Pointly';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Général')->schema([
                TextInput::make('name')->label('Nom')->required(),
                Toggle::make('enabled')->label('Activée'),
                TextInput::make('sort_order')->label('Ordre')->numeric()->default(0),
            ])->columns(3),
            Section::make('D17')
                ->visible(fn (?LocalPaymentMethodConfig $record) => $record?->slug === LocalPaymentMethod::D17)
                ->schema([
                    TextInput::make('settings.d17_number')->label('Numéro D17'),
                    TextInput::make('settings.account_name')->label('Nom du compte'),
                    Textarea::make('settings.instructions_fr')->label('Instructions (FR)')->rows(3),
                    Textarea::make('settings.instructions_ar')->label('Instructions (AR)')->rows(3),
                ])->columns(2),
            Section::make('Virement bancaire')
                ->visible(fn (?LocalPaymentMethodConfig $record) => $record?->slug === LocalPaymentMethod::BankTransfer)
                ->schema([
                    TextInput::make('settings.bank_name')->label('Banque'),
                    TextInput::make('settings.rib')->label('RIB'),
                    TextInput::make('settings.account_holder')->label('Titulaire'),
                    Textarea::make('settings.instructions_fr')->label('Instructions (FR)')->rows(3),
                    Textarea::make('settings.instructions_ar')->label('Instructions (AR)')->rows(3),
                ])->columns(2),
            Section::make('Virement postal')
                ->visible(fn (?LocalPaymentMethodConfig $record) => $record?->slug === LocalPaymentMethod::PostalTransfer)
                ->schema([
                    TextInput::make('settings.ccp')->label('Numéro CCP'),
                    TextInput::make('settings.rib')->label('RIB postal'),
                    TextInput::make('settings.account_holder')->label('Titulaire'),
                    Textarea::make('settings.instructions_fr')->label('Instructions (FR)')->rows(3),
                    Textarea::make('settings.instructions_ar')->label('Instructions (AR)')->rows(3),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Méthode'),
                TextColumn::make('slug')->label('Slug'),
                IconColumn::make('enabled')->label('Active')->boolean(),
                TextColumn::make('sort_order')->label('Ordre'),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocalPaymentMethods::route('/'),
            'edit' => EditLocalPaymentMethod::route('/{record}/edit'),
        ];
    }
}
