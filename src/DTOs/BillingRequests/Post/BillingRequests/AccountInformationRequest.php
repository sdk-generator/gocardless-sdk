<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\Post\BillingRequests;

use \GoCardlessSDK\Collections\CreateBillingRequestBodyBillingRequestsAccountInformationRequestScopes;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AccountInformationRequest extends DTO
{
    #[Required]
    public string $country_code;

    #[Required]
    public CreateBillingRequestBodyBillingRequestsAccountInformationRequestScopes $scopes;
}
