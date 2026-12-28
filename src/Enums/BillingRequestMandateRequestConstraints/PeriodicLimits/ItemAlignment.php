<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums\BillingRequestMandateRequestConstraints\PeriodicLimits;

enum ItemAlignment: string
{
    case Calendar = 'calendar';
    case CreationDate = 'creation_date';
}
