<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum PayoutStatus: string
{
    case Bounced = 'bounced';
    case Paid = 'paid';
    case Pending = 'pending';
}
