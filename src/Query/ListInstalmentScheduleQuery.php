<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListInstalmentScheduleQueryCreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListInstalmentScheduleQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListInstalmentScheduleQueryCreatedAt $created_at;

    public string $customer;

    public int|string $limit;

    public string $mandate;

    /** @var string|array<array-key, mixed> */
    public string|array $status;
}
