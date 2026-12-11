<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Mandate;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Mandate\ImportEntry> */
final class ImportEntryArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Mandate\ImportEntry::class;
}
