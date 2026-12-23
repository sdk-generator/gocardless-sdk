<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\MandateImportEntryStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ListMandateImportEntryQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public int|string $limit;

    #[Required]
    public string $mandate_import;

    public MandateImportEntryStatus $status;
}
