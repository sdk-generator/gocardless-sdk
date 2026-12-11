<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Payout;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Payout\Item> */
final class ItemArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Payout\Item::class;
}
