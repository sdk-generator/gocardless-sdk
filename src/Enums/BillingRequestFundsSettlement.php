<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum BillingRequestFundsSettlement: string
{
    case Direct = 'direct';
    case Managed = 'managed';
}
