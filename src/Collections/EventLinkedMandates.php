<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\Mandate;
use \TypedArray\TypedCollection;

final class EventLinkedMandates extends TypedCollection
{
    protected Mandate $type;
}
