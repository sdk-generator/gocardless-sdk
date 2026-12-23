<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestFlowSingleResourceResponse extends DTO
{
    public BillingRequestFlow $billing_request_flows;
}
