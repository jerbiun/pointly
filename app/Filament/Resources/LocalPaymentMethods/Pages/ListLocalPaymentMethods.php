<?php

namespace App\Filament\Resources\LocalPaymentMethods\Pages;

use App\Filament\Resources\LocalPaymentMethods\LocalPaymentMethodResource;
use Filament\Resources\Pages\ListRecords;

class ListLocalPaymentMethods extends ListRecords
{
    protected static string $resource = LocalPaymentMethodResource::class;
}
