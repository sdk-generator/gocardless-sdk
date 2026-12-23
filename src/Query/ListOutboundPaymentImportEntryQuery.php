<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ListOutboundPaymentImportEntryQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public int|string $limit;

    #[Required]
    public string $outbound_payment_import;
}
