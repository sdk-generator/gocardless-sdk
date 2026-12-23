<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\TaxRate;
use \TypedArray\TypedCollection;

final class TaxRateMultiResourceResponseTaxRates extends TypedCollection
{
    protected TaxRate $type;
}
