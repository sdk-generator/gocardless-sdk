<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum RefundRefundType: string
{
    case Mandate = 'mandate';
    case Payment = 'payment';
}
