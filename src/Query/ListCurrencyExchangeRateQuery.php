<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class ListCurrencyExchangeRateQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public int|string $limit;

    public string $source;

    public string $target;
}
