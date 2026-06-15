<?php

namespace App\Enums;

enum LocalPaymentMethod: string
{
    case D17 = 'd17';
    case BankTransfer = 'bank_transfer';
    case PostalTransfer = 'postal_transfer';
}
