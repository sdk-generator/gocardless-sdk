<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PayoutPayoutType: string
{
    case Merchant = 'merchant';
    case Partner = 'partner';
}
