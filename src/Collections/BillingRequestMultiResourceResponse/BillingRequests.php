<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequestMultiResourceResponse;

use \GoCardlessSDK\DTOs\BillingRequestMultiResourceResponse\BillingRequests\Item;
use \TypedArray\TypedCollection;

final class BillingRequests extends TypedCollection
{
    protected Item $type;
}
