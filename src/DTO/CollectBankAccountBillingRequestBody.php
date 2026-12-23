<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CollectBankAccountBillingRequestBody extends DTO
{
    public CollectBankAccountBillingRequestBodyBillingRequests $billing_requests;
}
