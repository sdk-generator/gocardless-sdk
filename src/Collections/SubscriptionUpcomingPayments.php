<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\SubscriptionUpcomingPaymentsItem;
use \TypedArray\TypedCollection;

final class SubscriptionUpcomingPayments extends TypedCollection
{
    protected SubscriptionUpcomingPaymentsItem $type;
}
