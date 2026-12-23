<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions\Actions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SelectInstitution extends DTO
{
    #[Required]
    public string $country_code;

    #[Required]
    public string $institution;
}
