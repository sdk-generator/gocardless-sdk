<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBillingRequestFlowBody extends DTO
{
    public CreateBillingRequestFlowBodyBillingRequestFlows $billing_request_flows;
}
