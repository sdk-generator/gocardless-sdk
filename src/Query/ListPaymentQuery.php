<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTOs\Payments\Get\Query\{ChargeDate, CreatedAt};
use \GoCardlessSDK\Enums\{PaymentCurrency, PaymentSortDirection, PaymentSortField, PaymentStatus};
use \SDKRuntime\Request\QueryParams;

final class ListPaymentQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ChargeDate $charge_date;

    public CreatedAt $created_at;

    public string $creditor;

    public PaymentCurrency $currency;

    public string $customer;

    /** @var string|array<array-key, mixed> */
    public string|array $include;

    public int|string $limit;

    public string $mandate;

    public ?string $scheme;

    public PaymentSortDirection $sort_direction;

    public PaymentSortField $sort_field;

    public PaymentStatus $status;

    public string $subscription;
}
