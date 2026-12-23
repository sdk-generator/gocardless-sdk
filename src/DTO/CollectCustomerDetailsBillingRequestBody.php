<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CollectCustomerDetailsBillingRequestBody extends DTO
{
    public CollectCustomerDetailsBillingRequestBodyBillingRequests $billing_requests;
}
