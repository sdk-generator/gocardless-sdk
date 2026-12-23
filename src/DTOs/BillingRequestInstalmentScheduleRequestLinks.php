<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentScheduleRequestLinks extends DTO
{
    public string $instalment_schedule;
}
