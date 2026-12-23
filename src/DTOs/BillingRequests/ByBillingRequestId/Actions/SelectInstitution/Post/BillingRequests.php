<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\ByBillingRequestId\Actions\SelectInstitution\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequests extends DTO
{
    #[Required]
    public string $country_code;

    #[Required]
    public string $institution;
}
