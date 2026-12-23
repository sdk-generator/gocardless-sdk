<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBillingRequestBody extends DTO
{
    public CreateBillingRequestBodyBillingRequests $billing_requests;
}
