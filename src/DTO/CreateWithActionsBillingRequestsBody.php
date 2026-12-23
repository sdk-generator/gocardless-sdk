<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateWithActionsBillingRequestsBody extends DTO
{
    public CreateWithActionsBillingRequestsBodyBillingRequestWithActions $billing_request_with_actions;
}
