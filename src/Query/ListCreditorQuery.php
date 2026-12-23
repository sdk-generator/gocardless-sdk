<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListCreditorQueryCreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListCreditorQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListCreditorQueryCreatedAt $created_at;

    public int|string $limit;
}
