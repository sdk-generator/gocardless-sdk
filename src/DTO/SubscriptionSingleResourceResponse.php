<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SubscriptionSingleResourceResponse extends DTO
{
    public Subscription $subscriptions;
}
