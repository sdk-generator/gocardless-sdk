<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions;

use \GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public BillingRequestWithActions $billing_request_with_actions;
}
