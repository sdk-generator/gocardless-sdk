<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\CustomerBankAccounts\Get\Query\CreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListCustomerBankAccountQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public string $customer;

    public string|bool $enabled;

    public int|string $limit;
}
