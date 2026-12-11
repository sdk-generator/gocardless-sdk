<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Payment;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Payment\AnyOfAmountStringable> */
final class AnyOfAmountStringableArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Payment\AnyOfAmountStringable::class;
}
