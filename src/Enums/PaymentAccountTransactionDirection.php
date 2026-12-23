<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PaymentAccountTransactionDirection: string
{
    case Credit = 'credit';
    case Debit = 'debit';
}
