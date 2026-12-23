<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestMandateRequestLinks extends DTO
{
    public string $mandate;
}
