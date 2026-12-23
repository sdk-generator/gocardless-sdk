<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class NotifyBillingRequestBody extends DTO
{
    public NotifyBillingRequestBodyBillingRequests $billing_requests;
}
