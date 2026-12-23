<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\SubscriptionUpcomingPayments\Item;
use \TypedArray\TypedCollection;

final class SubscriptionUpcomingPayments extends TypedCollection
{
    protected Item $type;
}
