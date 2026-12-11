<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\PayerAuthorisation;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\PayerAuthorisation\IncompleteField> */
final class IncompleteFieldArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\PayerAuthorisation\IncompleteField::class;
}
