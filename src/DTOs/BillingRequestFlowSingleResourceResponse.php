<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingRequestFlowSingleResourceResponse extends DTO
{
    public BillingRequestFlow $billing_request_flows;
}
