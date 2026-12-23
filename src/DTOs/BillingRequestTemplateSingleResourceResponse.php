<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingRequestTemplateSingleResourceResponse extends DTO
{
    public BillingRequestTemplate $billing_request_templates;
}
