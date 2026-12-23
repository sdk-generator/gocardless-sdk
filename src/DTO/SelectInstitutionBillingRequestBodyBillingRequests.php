<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SelectInstitutionBillingRequestBodyBillingRequests extends DTO
{
    #[Required]
    public string $country_code;

    #[Required]
    public string $institution;
}
