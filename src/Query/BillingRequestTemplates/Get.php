<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\BillingRequestTemplates;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public int|string $limit;

    public ?string $payment_request_scheme;
}
