<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\NegativeBalanceLimitCurrency;
use \SDKRuntime\Request\QueryParams;

final class ListNegativeBalanceLimitQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $creditor;

    public NegativeBalanceLimitCurrency $currency;

    public int|string $limit;
}
