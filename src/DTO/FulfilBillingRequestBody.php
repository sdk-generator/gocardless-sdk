<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class FulfilBillingRequestBody extends DTO
{
    public FulfilBillingRequestBodyBillingRequests $billing_requests;
}
