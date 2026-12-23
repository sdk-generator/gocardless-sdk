<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\BillingRequests\CreateWithActions\Post\BillingRequestWithActions;

use \SDKRuntime\Models\DTO;

final class Links extends DTO
{
    public string $creditor;

    public string $customer;

    public string $customer_bank_account;
}
