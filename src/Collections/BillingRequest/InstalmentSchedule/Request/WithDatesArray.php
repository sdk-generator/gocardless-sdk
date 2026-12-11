<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\BillingRequest\InstalmentSchedule\Request;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\BillingRequest\InstalmentSchedule\Request\WithDatesDTO> */
final class WithDatesArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\BillingRequest\InstalmentSchedule\Request\WithDatesDTO::class;
}
