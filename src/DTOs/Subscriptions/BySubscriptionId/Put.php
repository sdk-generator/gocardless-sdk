<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId;

use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Put\Subscriptions;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public Subscriptions $subscriptions;
}
