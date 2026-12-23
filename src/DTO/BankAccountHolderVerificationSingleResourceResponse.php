<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BankAccountHolderVerificationSingleResourceResponse extends DTO
{
    public BankAccountHolderVerification $bank_account_holder_verifications;
}
