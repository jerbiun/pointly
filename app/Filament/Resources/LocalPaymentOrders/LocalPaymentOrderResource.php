<?php

namespace App\Filament\Resources\LocalPaymentOrders;

use App\Enums\LocalPaymentMethod;
use App\Enums\LocalPaymentOrderStatus;
use App\Filament\Resources\LocalPaymentOrders\Pages\ListLocalPaymentOrders;
use App\Filament\Resources\LocalPaymentOrders\Pages\ViewLocalPaymentOrder;
use App\Models\LocalPaymentOrder;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class LocalPaymentOrderResource extends Resource
{
    protected static ?string $model = LocalPaymentOrder::class;

    protected static BackedEnum|string|null $navigationIcon = 'phosphor-receipt-duotone';

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Paiements en attente';

    protected static ?string $modelLabel = 'Paiement';

    protected static ?string $pluralModelLabel = 'Paiements';

    protected static string|\UnitEnum|null $navigationGroup = 'Pointly';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = LocalPaymentOrder::query()
            ->whereIn('status', [LocalPaymentOrderStatus::Pending, LocalPaymentOrderStatus::UnderReview])
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('household.name')->label('Famille')->searchable(),
                TextColumn::make('plan.name')->label('Plan'),
                TextColumn::make('payment_method')
                    ->label('Méthode')
                    ->formatStateUsing(fn (LocalPaymentMethod $state) => match ($state) {
                        LocalPaymentMethod::D17 => 'D17',
                        LocalPaymentMethod::BankTransfer => 'Virement bancaire',
                        LocalPaymentMethod::PostalTransfer => 'Virement postal',
                    }),
                TextColumn::make('amount_tnd')->label('Montant TND'),
                TextColumn::make('payment_reference')->label('Référence')->limit(20),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (LocalPaymentOrderStatus $state) => match ($state) {
                        LocalPaymentOrderStatus::Pending => 'En attente',
                        LocalPaymentOrderStatus::UnderReview => 'En revue',
                        LocalPaymentOrderStatus::Approved => 'Approuvé',
                        LocalPaymentOrderStatus::Rejected => 'Rejeté',
                    })
                    ->color(fn (LocalPaymentOrderStatus $state) => match ($state) {
                        LocalPaymentOrderStatus::Pending, LocalPaymentOrderStatus::UnderReview => 'warning',
                        LocalPaymentOrderStatus::Approved => 'success',
                        LocalPaymentOrderStatus::Rejected => 'danger',
                    }),
                TextColumn::make('created_at')->label('Soumis le')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        LocalPaymentOrderStatus::Pending->value => 'En attente',
                        LocalPaymentOrderStatus::UnderReview->value => 'En revue',
                        LocalPaymentOrderStatus::Approved->value => 'Approuvé',
                        LocalPaymentOrderStatus::Rejected->value => 'Rejeté',
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Paiement')->schema([
                TextEntry::make('id')->label('#'),
                TextEntry::make('household.name')->label('Famille'),
                TextEntry::make('user.email')->label('Soumis par'),
                TextEntry::make('plan.name')->label('Plan'),
                TextEntry::make('billing_cycle')->label('Cycle'),
                TextEntry::make('amount_tnd')->label('Montant TND'),
                TextEntry::make('payment_method')
                    ->label('Méthode')
                    ->formatStateUsing(fn (LocalPaymentMethod $state) => match ($state) {
                        LocalPaymentMethod::D17 => 'D17',
                        LocalPaymentMethod::BankTransfer => 'Virement bancaire',
                        LocalPaymentMethod::PostalTransfer => 'Virement postal',
                    }),
                TextEntry::make('payment_reference')->label('Référence client'),
                TextEntry::make('user_notes')->label('Notes client')->placeholder('—'),
                TextEntry::make('admin_notes')->label('Notes admin')->placeholder('—'),
                TextEntry::make('status')
                    ->label('Statut')
                    ->formatStateUsing(fn (LocalPaymentOrderStatus $state) => match ($state) {
                        LocalPaymentOrderStatus::Pending => 'En attente',
                        LocalPaymentOrderStatus::UnderReview => 'En revue',
                        LocalPaymentOrderStatus::Approved => 'Approuvé',
                        LocalPaymentOrderStatus::Rejected => 'Rejeté',
                    }),
                TextEntry::make('created_at')->label('Soumis le')->dateTime(),
                TextEntry::make('reviewed_at')->label('Revu le')->dateTime()->placeholder('—'),
            ])->columns(2),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListLocalPaymentOrders::route('/'),
            'view' => ViewLocalPaymentOrder::route('/{record}'),
        ];
    }
}
