<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTOs\CreditorSchemeIdentifiers\Item;
use \TypedArray\TypedCollection;

final class CreditorSchemeIdentifiers extends TypedCollection
{
    protected Item $type;
}
