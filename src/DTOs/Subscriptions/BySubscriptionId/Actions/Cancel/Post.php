<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Cancel;

use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Cancel\Post\Subscriptions;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Subscriptions $subscriptions;
}
