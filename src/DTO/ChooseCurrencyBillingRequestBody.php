<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ChooseCurrencyBillingRequestBody extends DTO
{
    public ChooseCurrencyBillingRequestBodyBillingRequests $billing_requests;
}
