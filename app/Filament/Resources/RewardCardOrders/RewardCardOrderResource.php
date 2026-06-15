<?php

namespace App\Filament\Resources\RewardCardOrders;

use App\Enums\RewardCardOrderStatus;
use App\Filament\Resources\RewardCardOrders\Pages\ListRewardCardOrders;
use App\Filament\Resources\RewardCardOrders\Pages\ViewRewardCardOrder;
use App\Models\RewardCardOrder;
use BackedEnum;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RewardCardOrderResource extends Resource
{
    protected static ?string $model = RewardCardOrder::class;

    protected static BackedEnum|string|null $navigationIcon = 'phosphor-truck-duotone';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Commandes cartes';

    protected static ?string $modelLabel = 'Commande carte';

    protected static ?string $pluralModelLabel = 'Commandes cartes';

    protected static string|\UnitEnum|null $navigationGroup = 'Pointly';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('household.name')->label('Famille')->searchable(),
                TextColumn::make('recipient_name')->label('Destinataire')->searchable(),
                TextColumn::make('phone')->label('Téléphone'),
                TextColumn::make('total_tnd')->label('Total TND')->sortable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (RewardCardOrderStatus $state) => match ($state) {
                        RewardCardOrderStatus::Pending => 'En attente',
                        RewardCardOrderStatus::Shipped => 'Expédiée',
                        RewardCardOrderStatus::Delivered => 'Livrée + payée',
                        RewardCardOrderStatus::Cancelled => 'Annulée',
                    })
                    ->color(fn (RewardCardOrderStatus $state) => match ($state) {
                        RewardCardOrderStatus::Pending => 'warning',
                        RewardCardOrderStatus::Shipped => 'info',
                        RewardCardOrderStatus::Delivered => 'success',
                        RewardCardOrderStatus::Cancelled => 'danger',
                    }),
                TextColumn::make('created_at')->label('Créée le')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        RewardCardOrderStatus::Pending->value => 'En attente',
                        RewardCardOrderStatus::Shipped->value => 'Expédiée',
                        RewardCardOrderStatus::Delivered->value => 'Livrée + payée',
                        RewardCardOrderStatus::Cancelled->value => 'Annulée',
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Commande')->schema([
                TextEntry::make('id')->label('#'),
                TextEntry::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (RewardCardOrderStatus $state) => match ($state) {
                        RewardCardOrderStatus::Pending => 'En attente',
                        RewardCardOrderStatus::Shipped => 'Expédiée',
                        RewardCardOrderStatus::Delivered => 'Livrée + payée',
                        RewardCardOrderStatus::Cancelled => 'Annulée',
                    }),
                TextEntry::make('total_tnd')->label('Total TND'),
                TextEntry::make('household.name')->label('Famille'),
                TextEntry::make('user.email')->label('Commandé par'),
                TextEntry::make('notes')->label('Notes client')->placeholder('—'),
                TextEntry::make('admin_notes')->label('Notes admin')->placeholder('—'),
                TextEntry::make('created_at')->label('Créée le')->dateTime(),
                TextEntry::make('shipped_at')->label('Expédiée le')->dateTime()->placeholder('—'),
                TextEntry::make('delivered_at')->label('Livrée le')->dateTime()->placeholder('—'),
            ])->columns(2),
            Section::make('Livraison')->schema([
                TextEntry::make('recipient_name')->label('Nom'),
                TextEntry::make('phone')->label('Téléphone'),
                TextEntry::make('governorate')->label('Gouvernorat'),
                TextEntry::make('city')->label('Ville'),
                TextEntry::make('address_line')->label('Adresse')->columnSpanFull(),
            ])->columns(2),
            Section::make('Articles')->schema([
                RepeatableEntry::make('items')
                    ->schema([
                        TextEntry::make('product_title')->label('Carte'),
                        TextEntry::make('quantity')->label('Qté'),
                        TextEntry::make('unit_price_tnd')->label('Prix unit. TND'),
                        TextEntry::make('pro_duration_months')->label('Mois Pro'),
                    ])
                    ->columns(4),
            ]),
            Section::make('Codes d\'activation')
                ->description('Les codes sont générés à la livraison. Imprimez-les sur les cartes physiques.')
                ->schema([
                    RepeatableEntry::make('codes')
                        ->schema([
                            TextEntry::make('id')->label('ID'),
                            TextEntry::make('pro_duration_months')->label('Mois'),
                            TextEntry::make('activated_at')
                                ->label('Activé le')
                                ->dateTime()
                                ->placeholder('Non activé'),
                        ])
                        ->columns(3),
                ])
                ->visible(fn (RewardCardOrder $record) => $record->codes()->exists()),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRewardCardOrders::route('/'),
            'view' => ViewRewardCardOrder::route('/{record}'),
        ];
    }
}
