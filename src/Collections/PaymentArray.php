<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Payment> */
final class PaymentArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Payment::class;
}
