<?php

namespace App\Filament\Resources\RewardCardProducts\Pages;

use App\Filament\Resources\RewardCardProducts\RewardCardProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRewardCardProducts extends ListRecords
{
    protected static string $resource = RewardCardProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
