<?php
declare(strict_types=1);

namespace GoCardlessSDK\Enums\BillingRequestActions;

enum ItemStatus: string
{
    case Completed = 'completed';
    case Pending = 'pending';
}
