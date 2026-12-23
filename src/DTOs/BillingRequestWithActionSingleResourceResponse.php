<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingRequestWithActionSingleResourceResponse extends DTO
{
    public BillingRequestWithAction $billing_request_with_actions;
}
