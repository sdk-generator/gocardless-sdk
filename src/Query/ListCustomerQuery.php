<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListCustomerQueryCreatedAt;
use \GoCardlessSDK\Enums\{BalanceCurrency, CustomerSortDirection, CustomerSortField, InstitutionIncludeDisabled};
use \SDKRuntime\Request\QueryParams;

final class ListCustomerQuery extends QueryParams
{
    public InstitutionIncludeDisabled $action_required;

    public ?string $after;

    public ?string $before;

    public ListCustomerQueryCreatedAt $created_at;

    public BalanceCurrency $currency;

    public int|string $limit;

    public CustomerSortDirection $sort_direction;

    public CustomerSortField $sort_field;
}
