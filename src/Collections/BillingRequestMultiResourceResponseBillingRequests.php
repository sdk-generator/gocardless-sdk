<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\BillingRequestMultiResourceResponseBillingRequestsItem;
use \TypedArray\TypedCollection;

final class BillingRequestMultiResourceResponseBillingRequests extends TypedCollection
{
    protected BillingRequestMultiResourceResponseBillingRequestsItem $type;
}
