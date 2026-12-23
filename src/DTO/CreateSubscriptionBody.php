<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateSubscriptionBody extends DTO
{
    public CreateSubscriptionBodySubscriptions $subscriptions;
}
