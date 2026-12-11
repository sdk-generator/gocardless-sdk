<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\Enums\DetailsLookupSchemeEnum|null> */
final class AvailableDebitSchemesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\Enums\DetailsLookupSchemeEnum::class . '|null';
}
