<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\PayoutItemTaxesItem;
use \TypedArray\TypedCollection;

final class PayoutItemTaxes extends TypedCollection
{
    protected PayoutItemTaxesItem $type;
}
