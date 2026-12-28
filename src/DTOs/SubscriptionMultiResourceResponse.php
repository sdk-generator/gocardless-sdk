<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\SubscriptionArray;
use \SDKRuntime\Models\DTO;

final class SubscriptionMultiResourceResponse extends DTO
{
    public SubscriptionPaginationMeta $meta;

    public SubscriptionArray $subscriptions;
}
