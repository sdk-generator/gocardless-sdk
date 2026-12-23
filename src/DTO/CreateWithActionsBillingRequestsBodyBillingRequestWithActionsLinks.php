<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateWithActionsBillingRequestsBodyBillingRequestWithActionsLinks extends DTO
{
    public string $creditor;

    public string $customer;

    public string $customer_bank_account;
}
