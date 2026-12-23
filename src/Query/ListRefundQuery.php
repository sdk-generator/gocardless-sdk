<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListRefundQueryCreatedAt;
use \GoCardlessSDK\Enums\RefundRefundType;
use \SDKRuntime\Request\QueryParams;

final class ListRefundQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListRefundQueryCreatedAt $created_at;

    public int|string $limit;

    public string $mandate;

    public string $payment;

    public RefundRefundType $refund_type;
}
