<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\CurrencyExchangeRate> */
final class CurrencyExchangeRateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\CurrencyExchangeRate::class;
}
