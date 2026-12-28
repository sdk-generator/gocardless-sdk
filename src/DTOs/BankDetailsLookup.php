<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BankDetailsLookupAvailableDebitSchemes;
use \GoCardlessSDK\Enums\BankDetailsLookupPayerNameVerificationResult;
use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;

final class BankDetailsLookup extends DTO
{
    #[Required]
    public BankDetailsLookupAvailableDebitSchemes $available_debit_schemes;

    #[Required, NullableField]
    public ?string $bank_name;

    #[Required, NullableField]
    public ?string $bic;

    #[Required, NullableField]
    public ?BankDetailsLookupPayerNameVerificationResult $payer_name_verification_result;
}
