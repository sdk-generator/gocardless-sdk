<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\EventCustomerNotificationsItem;
use \TypedArray\TypedCollection;

final class EventCustomerNotifications extends TypedCollection
{
    protected EventCustomerNotificationsItem $type;
}
