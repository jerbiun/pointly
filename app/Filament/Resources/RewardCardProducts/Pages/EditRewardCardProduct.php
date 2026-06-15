<?php

namespace App\Filament\Resources\RewardCardProducts\Pages;

use App\Filament\Resources\RewardCardProducts\RewardCardProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRewardCardProduct extends EditRecord
{
    protected static string $resource = RewardCardProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
