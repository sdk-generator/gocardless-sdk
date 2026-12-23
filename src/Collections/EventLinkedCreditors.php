<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\Creditor;
use \TypedArray\TypedCollection;

final class EventLinkedCreditors extends TypedCollection
{
    protected Creditor $type;
}
