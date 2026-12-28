<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\Fulfil;

use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\Fulfil\Post\BillingRequests;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequests $billing_requests;
}
