<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BillingRequestTemplateArray;
use \SDKRuntime\Models\DTO;

final class BillingRequestTemplateMultiResourceResponse extends DTO
{
    public BillingRequestTemplateArray $billing_request_templates;

    public BillingRequestTemplatePaginationMeta $meta;
}
