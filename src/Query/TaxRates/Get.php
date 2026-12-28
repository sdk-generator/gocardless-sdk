<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\TaxRates;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $jurisdiction;

    public int|string $limit;
}
