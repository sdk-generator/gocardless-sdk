<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\PayoutItems;

use \GoCardlessSDK\Enums\PayoutItemInclude2020TaxCutover;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public PayoutItemInclude2020TaxCutover $include_2020_tax_cutover;

    public int|string $limit;

    #[Required]
    public string $payout;
}
