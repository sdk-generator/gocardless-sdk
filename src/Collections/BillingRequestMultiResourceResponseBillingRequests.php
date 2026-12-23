<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\BillingRequestMultiResourceResponse\BillingRequests\Item;
use \TypedArray\TypedCollection;

final class BillingRequestMultiResourceResponseBillingRequests extends TypedCollection
{
    protected Item $type;
}
