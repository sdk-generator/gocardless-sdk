<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\Customers\Get\Query\CreatedAt;
use \GoCardlessSDK\Enums\{CustomerCurrency, CustomerSortDirection, CustomerSortField};
use \GoCardlessSDK\Enums\Customers\Get\QueryActionRequired;
use \SDKRuntime\Request\QueryParams;

final class ListCustomerQuery extends QueryParams
{
    public QueryActionRequired $action_required;

    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public CustomerCurrency $currency;

    public int|string $limit;

    public CustomerSortDirection $sort_direction;

    public CustomerSortField $sort_field;
}
