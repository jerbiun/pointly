<?php

namespace App\Filament\Resources\LocalPaymentOrders\Pages;

use App\Filament\Resources\LocalPaymentOrders\LocalPaymentOrderResource;
use Filament\Resources\Pages\ListRecords;

class ListLocalPaymentOrders extends ListRecords
{
    protected static string $resource = LocalPaymentOrderResource::class;
}
