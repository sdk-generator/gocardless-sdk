<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\SchemeIdentifier;
use \TypedArray\TypedCollection;

final class SchemeIdentifierArray extends TypedCollection
{
    protected SchemeIdentifier $type;
}
