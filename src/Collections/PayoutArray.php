<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Payout> */
final class PayoutArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Payout::class;
}
