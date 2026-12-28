<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequests\ByBillingRequestId\Institutions\Get\Response200;

use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Institutions\Get\Response200\Institutions\Item;
use \TypedArray\TypedCollection;

final class Institutions extends TypedCollection
{
    protected Item $type;
}
