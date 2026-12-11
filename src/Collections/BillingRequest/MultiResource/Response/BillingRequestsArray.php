<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequest\MultiResource\Response;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\BillingRequest\MultiResource\Response\BillingRequestsDTO> */
final class BillingRequestsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\BillingRequest\MultiResource\Response\BillingRequestsDTO::class;
}
