<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Pause;

use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Pause\Post\Subscriptions;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Subscriptions $subscriptions;
}
