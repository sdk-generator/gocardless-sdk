<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\OutboundPaymentStatus;
use \SDKRuntime\Request\QueryParams;

final class ListOutboundPaymentQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public string $created_from;

    public string $created_to;

    public int|string $limit;

    public OutboundPaymentStatus $status;
}
