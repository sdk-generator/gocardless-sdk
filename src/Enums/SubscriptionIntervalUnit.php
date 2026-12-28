<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums;

enum SubscriptionIntervalUnit: string
{
    case Monthly = 'monthly';
    case Weekly = 'weekly';
    case Yearly = 'yearly';
}
