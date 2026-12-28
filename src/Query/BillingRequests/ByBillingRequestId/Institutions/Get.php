<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\BillingRequests\ByBillingRequestId\Institutions;

use \GoCardlessSDK\Enums\InstitutionIncludeDisabled;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $country_code;

    /** @var string|array<array-key, mixed> */
    public string|array $ids;

    public InstitutionIncludeDisabled $include_disabled;

    public string $search;
}
