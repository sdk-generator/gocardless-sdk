<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PaymentSortField: string
{
    case Amount = 'amount';
    case ChargeDate = 'charge_date';
}
