<?php

declare(strict_types=1);

namespace GoCardlessSDK\Collections\Event;

/** @extends \TypedArray\TypedArray<\GoCardlessSDK\DTOs\Event\CustomerNotificationsDTO> */
final class CustomerNotificationsArray extends \TypedArray\TypedArray
{
    protected string $expected_type = \GoCardlessSDK\DTOs\Event\CustomerNotificationsDTO::class;
}
