<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Subscription;
use \TypedArray\TypedCollection;

final class SubscriptionMultiResourceResponseSubscriptions extends TypedCollection
{
    protected Subscription $type;
}
