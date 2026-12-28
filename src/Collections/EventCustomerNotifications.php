<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\EventCustomerNotifications\Item;
use \TypedArray\TypedCollection;

final class EventCustomerNotifications extends TypedCollection
{
    protected Item $type;
}
