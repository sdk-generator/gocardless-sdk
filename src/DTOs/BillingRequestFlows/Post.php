<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequestFlows;

use \GoCardlessSDK\DTOs\BillingRequestFlows\Post\BillingRequestFlows;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequestFlows $billing_request_flows;
}
