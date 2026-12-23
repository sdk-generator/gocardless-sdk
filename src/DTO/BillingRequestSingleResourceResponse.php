<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BillingRequestSingleResourceResponse extends DTO
{
    public BillingRequest $billing_requests;
}
