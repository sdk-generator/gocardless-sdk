<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListSubscriptionQueryCreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListSubscriptionQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListSubscriptionQueryCreatedAt $created_at;

    public string $customer;

    public int|string $limit;

    public string $mandate;

    /** @var string|array<array-key, mixed> */
    public string|array $status;
}
