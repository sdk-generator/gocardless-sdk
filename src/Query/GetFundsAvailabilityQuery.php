<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class GetFundsAvailabilityQuery extends QueryParams
{
    public string $amount;
}
