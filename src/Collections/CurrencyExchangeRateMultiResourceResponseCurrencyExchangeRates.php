<?php
declare(strict_types=1);

namespace GoCardlessSDK\Collections;

use \GoCardlessSDK\DTO\CurrencyExchangeRate;
use \TypedArray\TypedCollection;

final class CurrencyExchangeRateMultiResourceResponseCurrencyExchangeRates extends TypedCollection
{
    protected CurrencyExchangeRate $type;
}
