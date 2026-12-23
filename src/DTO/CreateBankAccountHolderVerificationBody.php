<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBankAccountHolderVerificationBody extends DTO
{
    public CreateBankAccountHolderVerificationBodyBankAccountHolderVerifications $bank_account_holder_verifications;
}
