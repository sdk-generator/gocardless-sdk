<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId;

use \GoCardlessSDK\DTOs\BillingRequestTemplates\ByBillingRequestTemplateId\Put\BillingRequestTemplates;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public BillingRequestTemplates $billing_request_templates;
}
