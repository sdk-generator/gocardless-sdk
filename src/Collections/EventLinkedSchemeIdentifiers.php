<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\SchemeIdentifier;
use \TypedArray\TypedCollection;

final class EventLinkedSchemeIdentifiers extends TypedCollection
{
    protected SchemeIdentifier $type;
}
