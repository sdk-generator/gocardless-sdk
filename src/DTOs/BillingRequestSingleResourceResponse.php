<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BillingRequestSingleResourceResponse extends DTO
{
    public BillingRequest $billing_requests;
}
