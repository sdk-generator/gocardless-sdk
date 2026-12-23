<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateBillingRequestTemplatesBody extends DTO
{
    public UpdateBillingRequestTemplatesBodyBillingRequestTemplates $billing_request_templates;
}
