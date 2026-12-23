<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BillingRequestAccountInformationRequestScopes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingRequestAccountInformationRequest extends DTO
{
    #[Required]
    public string $country_code;

    #[Required]
    public BillingRequestAccountInformationRequestScopes $scopes;
}
