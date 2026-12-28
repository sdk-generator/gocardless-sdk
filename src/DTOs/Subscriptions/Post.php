<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Subscriptions;

use \GoCardlessSDK\DTOs\Subscriptions\Post\Subscriptions;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Subscriptions $subscriptions;
}
