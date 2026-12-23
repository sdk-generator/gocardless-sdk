<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequest;
use \TypedArray\TypedCollection;

final class EventLinkedBillingRequests extends TypedCollection
{
    protected BillingRequest $type;
}
