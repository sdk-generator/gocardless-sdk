<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails;

use \GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails\Post\BillingRequests;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequests $billing_requests;
}
