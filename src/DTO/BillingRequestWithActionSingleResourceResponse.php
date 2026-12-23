<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestWithActionSingleResourceResponse extends DTO
{
    public BillingRequestWithAction $billing_request_with_actions;
}
