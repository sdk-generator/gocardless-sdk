<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequest;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\BillingRequest\Template> */
final class TemplateArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\BillingRequest\Template::class;
}
