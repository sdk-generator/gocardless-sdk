<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Subscription;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Subscription\UpcomingPaymentsDTO> */
final class UpcomingPaymentsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Subscription\UpcomingPaymentsDTO::class;
}
