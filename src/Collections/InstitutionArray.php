<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Institution> */
final class InstitutionArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Institution::class;
}
