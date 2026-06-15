<?php

namespace App\Filament\Resources\Households;

use App\Filament\Resources\Households\Pages\ListHouseholds;
use App\Filament\Resources\Households\Pages\ViewHousehold;
use App\Models\Household;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HouseholdResource extends Resource
{
    protected static ?string $model = Household::class;

    protected static BackedEnum|string|null $navigationIcon = 'phosphor-house-line-duotone';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Families';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('owner.name')->label('Owner')->searchable(),
                TextColumn::make('owner.email')->label('Owner email'),
                TextColumn::make('kids_count')->counts('kids')->label('Kids'),
                IconColumn::make('onboarding_completed')->boolean()->label('Onboarded'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('name'),
            TextEntry::make('owner.name')->label('Owner'),
            TextEntry::make('owner.email')->label('Owner email'),
            TextEntry::make('referral_code'),
            TextEntry::make('kids_count')->state(fn (Household $record) => $record->activeKids()->count())->label('Active kids'),
            TextEntry::make('members_count')->state(fn (Household $record) => $record->members()->count())->label('Members'),
            TextEntry::make('whatsapp_number')->label('WhatsApp'),
            TextEntry::make('created_at')->dateTime(),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListHouseholds::route('/'),
            'view' => ViewHousehold::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
