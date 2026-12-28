<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests;

use \GoCardlessSDK\DTOs\BillingRequests\Post\BillingRequests;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequests $billing_requests;
}
