<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Payout\Item;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Payout\Item\TaxesDTO> */
final class TaxesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Payout\Item\TaxesDTO::class;
}
