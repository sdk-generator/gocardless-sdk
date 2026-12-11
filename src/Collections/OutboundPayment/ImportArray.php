<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\OutboundPayment;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\OutboundPayment\Import> */
final class ImportArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\OutboundPayment\Import::class;
}
