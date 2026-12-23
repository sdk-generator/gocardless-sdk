<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestInstalmentScheduleRequestLinks extends DTO
{
    public string $instalment_schedule;
}
