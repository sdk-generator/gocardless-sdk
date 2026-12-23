<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\{ListPaymentQueryChargeDate, ListPaymentQueryCreatedAt};
use \GoCardlessSDK\Enums\{BalanceCurrency, CustomerSortDirection, PaymentSortField, PaymentStatus};
use \SDKRuntime\Request\QueryParams;

final class ListPaymentQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListPaymentQueryChargeDate $charge_date;

    public ListPaymentQueryCreatedAt $created_at;

    public string $creditor;

    public BalanceCurrency $currency;

    public string $customer;

    /** @var string|array<array-key, mixed> */
    public string|array $include;

    public int|string $limit;

    public string $mandate;

    public ?string $scheme;

    public CustomerSortDirection $sort_direction;

    public PaymentSortField $sort_field;

    public PaymentStatus $status;

    public string $subscription;
}
