<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\BillingRequestStatus;
use \SDKRuntime\Request\QueryParams;

final class ListBillingRequestQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $customer;

    public int|string $limit;

    public BillingRequestStatus $status;
}
