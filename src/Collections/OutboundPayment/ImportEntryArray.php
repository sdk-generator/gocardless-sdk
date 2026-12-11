<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\OutboundPayment;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\OutboundPayment\ImportEntry> */
final class ImportEntryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\OutboundPayment\ImportEntry::class;
}
