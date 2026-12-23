<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\ValueMap;
use \GoCardlessSDK\Enums\{BankAccountHolderVerificationResult, BankAccountHolderVerificationStatus};
use \SDKRuntime\Attributes\{AdditionalProperties, Required, Wire};
use \SDKRuntime\Models\DTO;

final class BankAccountHolderVerification extends DTO
{
    public ?string $actual_account_name;

    #[Required]
    public string $id;

    public BankAccountHolderVerificationResult $result;

    #[Required]
    public BankAccountHolderVerificationStatus $status;

    #[Wire('type')]
    public const string TYPE = 'confirmation_of_payee';

    #[AdditionalProperties]
    public ValueMap $additionalProperties;
}
