<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestTemplates;

use \GoCardlessSDK\DTOs\BillingRequestTemplates\Post\BillingRequestTemplates;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequestTemplates $billing_request_templates;
}
