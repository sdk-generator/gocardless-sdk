<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestTemplates\Post\BillingRequestTemplates;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;
}
