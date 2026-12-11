<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\Enums\ScopesEnum> */
final class ScopesEnumArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\Enums\ScopesEnum::class;
}
