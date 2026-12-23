<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\InstalmentSchedules\Get\Query\CreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListInstalmentScheduleQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public string $customer;

    public int|string $limit;

    public string $mandate;

    /** @var string|array<array-key, mixed> */
    public string|array $status;
}
