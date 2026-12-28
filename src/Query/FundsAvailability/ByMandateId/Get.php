<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\FundsAvailability\ByMandateId;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $amount;
}
