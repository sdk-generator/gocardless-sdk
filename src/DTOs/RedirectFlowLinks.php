<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class RedirectFlowLinks extends DTO
{
    public string $billing_request;

    public string $creditor;

    public string $customer;

    public string $customer_bank_account;

    public string $mandate;
}
