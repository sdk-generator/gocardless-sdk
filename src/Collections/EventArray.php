<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Event;
use \TypedArray\TypedCollection;

final class EventArray extends TypedCollection
{
    protected Event $type;
}
