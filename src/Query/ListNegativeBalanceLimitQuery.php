<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\BalanceCurrency;
use \SDKRuntime\Request\QueryParams;

final class ListNegativeBalanceLimitQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $creditor;

    public BalanceCurrency $currency;

    public int|string $limit;
}
