<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\PayerAuthorisations\ByPayerAuthorisationId\Put;

use \GoCardlessSDK\DTOs\{PayerAuthorisationBankAccount, PayerAuthorisationCustomer, PayerAuthorisationMandate};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PayerAuthorisations extends DTO
{
    #[Required]
    public PayerAuthorisationBankAccount $bank_account;

    #[Required]
    public PayerAuthorisationCustomer $customer;

    #[Required]
    public PayerAuthorisationMandate $mandate;
}
