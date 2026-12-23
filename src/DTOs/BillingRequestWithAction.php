<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \SDKRuntime\Attributes\{AdditionalProperties, Required};
use \SDKRuntime\Models\DTO;

final class BillingRequestWithAction extends DTO
{
    public ?BankAuthorisation $bank_authorisations;

    #[Required]
    public BillingRequest $billing_requests;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
