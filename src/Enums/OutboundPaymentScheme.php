<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum OutboundPaymentScheme: string
{
    case Bacs = 'bacs';
    case FasterPayments = 'faster_payments';
}
