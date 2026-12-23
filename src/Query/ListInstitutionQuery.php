<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\InstitutionIncludeDisabled;
use \SDKRuntime\Request\QueryParams;

final class ListInstitutionQuery extends QueryParams
{
    public string $branch_code;

    public string $country_code;

    public string $feature;

    public InstitutionIncludeDisabled $include_disabled;

    public string $scheme;
}
