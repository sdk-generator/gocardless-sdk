<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestFlowLinks extends DTO
{
    #[Required]
    public string $billing_request;
}
