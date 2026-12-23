<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateWithActionsBillingRequestsBodyBillingRequestWithActionsActionsSelectInstitution extends DTO
{
    #[Required]
    public string $country_code;

    #[Required]
    public string $institution;
}
