<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListOutboundPaymentImportQueryCreatedAt;
use \GoCardlessSDK\Enums\OutboundPaymentImportStatus;
use \SDKRuntime\Request\QueryParams;

final class ListOutboundPaymentImportQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListOutboundPaymentImportQueryCreatedAt $created_at;

    public int|string $limit;

    public OutboundPaymentImportStatus $status;
}
