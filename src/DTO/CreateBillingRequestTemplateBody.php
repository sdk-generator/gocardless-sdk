<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBillingRequestTemplateBody extends DTO
{
    public CreateBillingRequestTemplateBodyBillingRequestTemplates $billing_request_templates;
}
