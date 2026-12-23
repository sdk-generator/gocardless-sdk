<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\InstitutionIncludeDisabled;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ListPayoutItemQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public InstitutionIncludeDisabled $include_2020_tax_cutover;

    public int|string $limit;

    #[Required]
    public string $payout;
}
