<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\CreditorSchemeIdentifiersItem;
use \TypedArray\TypedCollection;

final class CreditorSchemeIdentifiers extends TypedCollection
{
    protected CreditorSchemeIdentifiersItem $type;
}
