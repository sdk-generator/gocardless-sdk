<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Collections\SubscriptionMultiResourceResponseSubscriptions;
use \SDKRuntime\Models\DTO;

final class SubscriptionMultiResourceResponse extends DTO
{
    public SubscriptionPaginationMeta $meta;

    public SubscriptionMultiResourceResponseSubscriptions $subscriptions;
}
