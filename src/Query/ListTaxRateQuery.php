<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListTaxRateQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $jurisdiction;

    public int|string $limit;
}
