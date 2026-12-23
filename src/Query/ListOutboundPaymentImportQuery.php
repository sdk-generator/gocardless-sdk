<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\OutboundPaymentImports\Get\Query\CreatedAt;
use \GoCardlessSDK\Enums\OutboundPaymentImportStatus;
use \SDKRuntime\Request\QueryParams;

final class ListOutboundPaymentImportQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public int|string $limit;

    public OutboundPaymentImportStatus $status;
}
