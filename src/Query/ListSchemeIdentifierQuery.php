<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListSchemeIdentifierQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $creditor;

    public int|string $limit;
}
