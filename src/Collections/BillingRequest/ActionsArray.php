<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequest;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\BillingRequest\ActionsDTO> */
final class ActionsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\BillingRequest\ActionsDTO::class;
}
