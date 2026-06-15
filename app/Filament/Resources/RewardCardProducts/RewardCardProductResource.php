<?php

namespace App\Filament\Resources\RewardCardProducts;

use App\Filament\Resources\RewardCardProducts\Pages\CreateRewardCardProduct;
use App\Filament\Resources\RewardCardProducts\Pages\EditRewardCardProduct;
use App\Filament\Resources\RewardCardProducts\Pages\ListRewardCardProducts;
use App\Models\RewardCardProduct;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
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

class RewardCardProductResource extends Resource
{
    protected static ?string $model = RewardCardProduct::class;

    protected static BackedEnum|string|null $navigationIcon = 'phosphor-gift-duotone';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Cartes récompense';

    protected static ?string $modelLabel = 'Carte récompense';

    protected static ?string $pluralModelLabel = 'Cartes récompense';

    protected static string|\UnitEnum|null $navigationGroup = 'Pointly';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Détails de la carte')
                ->description('Prix total TND (livraison incluse). Ex. : valeur 25 TND + 10 TND livraison = 35 TND.')
                ->schema([
                    TextInput::make('title')
                        ->label('Titre')
                        ->required()
                        ->maxLength(191),
                    Textarea::make('description')
                        ->label('Description')
                        ->rows(3)
                        ->columnSpanFull(),
                    TextInput::make('price_tnd')
                        ->label('Prix total (TND)')
                        ->required()
                        ->numeric()
                        ->minValue(0.001)
                        ->step(0.001),
                    TextInput::make('pro_duration_months')
                        ->label('Durée Pro (mois)')
                        ->required()
                        ->integer()
                        ->minValue(1)
                        ->maxValue(120),
                    TextInput::make('sort_order')
                        ->label('Ordre')
                        ->integer()
                        ->default(0)
                        ->minValue(0),
                    Toggle::make('active')
                        ->label('Active')
                        ->default(true),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Titre')->searchable()->sortable(),
                TextColumn::make('price_tnd')->label('Prix TND')->sortable(),
                TextColumn::make('pro_duration_months')->label('Mois Pro')->sortable(),
                IconColumn::make('active')->label('Active')->boolean(),
                TextColumn::make('sort_order')->label('Ordre')->sortable(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRewardCardProducts::route('/'),
            'create' => CreateRewardCardProduct::route('/create'),
            'edit' => EditRewardCardProduct::route('/{record}/edit'),
        ];
    }
}
