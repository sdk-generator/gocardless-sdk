<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequest\MandateRequestConstraints;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\BillingRequest\MandateRequestConstraints\PeriodicLimitsDTO> */
final class PeriodicLimitsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\BillingRequest\MandateRequestConstraints\PeriodicLimitsDTO::class;
}
