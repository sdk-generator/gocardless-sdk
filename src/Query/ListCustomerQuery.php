<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListCustomerQueryCreatedAt;
use \GoCardlessSDK\Enums\{ActionRequired, CustomerCurrency, CustomerSortDirection, CustomerSortField};
use \SDKRuntime\Request\QueryParams;

final class ListCustomerQuery extends QueryParams
{
    public ActionRequired $action_required;

    public ?string $after;

    public ?string $before;

    public ListCustomerQueryCreatedAt $created_at;

    public CustomerCurrency $currency;

    public int|string $limit;

    public CustomerSortDirection $sort_direction;

    public CustomerSortField $sort_field;
}
