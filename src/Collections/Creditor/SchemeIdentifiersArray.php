<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Creditor;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Creditor\SchemeIdentifiersDTO> */
final class SchemeIdentifiersArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Creditor\SchemeIdentifiersDTO::class;
}
