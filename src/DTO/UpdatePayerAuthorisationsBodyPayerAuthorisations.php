<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdatePayerAuthorisationsBodyPayerAuthorisations extends DTO
{
    #[Required]
    public PayerAuthorisationBankAccount $bank_account;

    #[Required]
    public PayerAuthorisationCustomer $customer;

    #[Required]
    public PayerAuthorisationMandate $mandate;
}
