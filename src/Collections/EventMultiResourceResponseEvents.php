<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Event;
use \TypedArray\TypedCollection;

final class EventMultiResourceResponseEvents extends TypedCollection
{
    protected Event $type;
}
