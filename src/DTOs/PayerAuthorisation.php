<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\{PayerAuthorisationIncompleteFields, ValueMap};
use \GoCardlessSDK\Enums\PayerAuthorisationStatus;
use \SDKRuntime\Attributes\{AdditionalProperties, NullableField, Required};
use \SDKRuntime\Models\DTO;

final class PayerAuthorisation extends DTO
{
    #[Required]
    public PayerAuthorisationBankAccount $bank_account;

    #[Required, NullableField]
    public ?string $created_at;

    #[Required]
    public PayerAuthorisationCustomer $customer;

    #[Required]
    public string $id;

    #[Required]
    public PayerAuthorisationIncompleteFields $incomplete_fields;

    #[Required]
    public PayerAuthorisationLinks $links;

    #[Required]
    public PayerAuthorisationMandate $mandate;

    #[Required]
    public PayerAuthorisationStatus $status;

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
