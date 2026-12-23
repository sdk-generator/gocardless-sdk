<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\ConfirmPayerDetails;

use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\ConfirmPayerDetails\Post\BillingRequests;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequests $billing_requests;
}
