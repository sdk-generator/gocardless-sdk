<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\CreditorBankAccountArray;
use \SDKRuntime\Models\DTO;

final class CreditorBankAccountMultiResourceResponse extends DTO
{
    public CreditorBankAccountArray $creditor_bank_accounts;

    public CreditorBankAccountPaginationMeta $meta;
}
