<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Resume;

use \GoCardlessSDK\DTOs\Subscriptions\BySubscriptionId\Actions\Resume\Post\Subscriptions;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Subscriptions $subscriptions;
}
