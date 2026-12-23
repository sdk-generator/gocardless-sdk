<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetFundsAvailabilityResponse200 extends DTO
{
    public bool $available;
}
