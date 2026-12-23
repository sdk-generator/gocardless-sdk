<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListCustomerBankAccountQueryCreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListCustomerBankAccountQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListCustomerBankAccountQueryCreatedAt $created_at;

    public string $customer;

    public string|bool $enabled;

    public int|string $limit;
}
