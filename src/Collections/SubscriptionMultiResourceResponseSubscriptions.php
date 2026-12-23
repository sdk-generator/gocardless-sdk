<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Subscription;
use \TypedArray\TypedCollection;

final class SubscriptionMultiResourceResponseSubscriptions extends TypedCollection
{
    protected Subscription $type;
}
