<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BillingRequestTemplateMultiResourceResponseBillingRequestTemplates;
use \SDKRuntime\Models\DTO;

final class BillingRequestTemplateMultiResourceResponse extends DTO
{
    public BillingRequestTemplateMultiResourceResponseBillingRequestTemplates $billing_request_templates;

    public BillingRequestTemplatePaginationMeta $meta;
}
