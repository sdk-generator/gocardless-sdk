<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\BillingRequest;
use \TypedArray\TypedCollection;

final class EventLinkedBillingRequests extends TypedCollection
{
    protected BillingRequest $type;
}
