<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BankAccountDetailSingleResourceResponse extends DTO
{
    public BankAccountDetail $bank_account_details;
}
