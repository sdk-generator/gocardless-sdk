<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ConfirmPayerDetailsBillingRequestBody extends DTO
{
    public ConfirmPayerDetailsBillingRequestBodyBillingRequests $billing_requests;
}
