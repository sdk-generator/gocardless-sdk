<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\NegativeBalanceLimits;

use \GoCardlessSDK\Enums\NegativeBalanceLimitCurrency;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $creditor;

    public NegativeBalanceLimitCurrency $currency;

    public int|string $limit;
}
