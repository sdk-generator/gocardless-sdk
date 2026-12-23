<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PayerAuthorisationLinks extends DTO
{
    public string $bank_account;

    public string $customer;

    public string $mandate;
}
