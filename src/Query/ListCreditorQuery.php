<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\Creditors\Get\Query\CreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListCreditorQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public int|string $limit;
}
