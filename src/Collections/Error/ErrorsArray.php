<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Error;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Error\ErrorsDTO> */
final class ErrorsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Error\ErrorsDTO::class;
}
