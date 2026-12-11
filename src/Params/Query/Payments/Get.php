<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Payments;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'charge_date' => 'deepObject',
        'created_at' => 'deepObject',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\Payments\Get\Query\ChargeDateDTO $charge_date;
    public ?\GoCardlessSDK\DTOs\Payments\Get\Query\CreatedAtDTO $created_at;
    public ?string $creditor;
    public ?\GoCardlessSDK\Enums\Currency\BalanceEnum $currency;
    public ?string $customer;
    public ?string $include;
    public int|string|null $limit;
    public ?string $mandate;
    public ?string $scheme;
    public ?\GoCardlessSDK\Enums\SortDirectionEnum $sort_direction;
    public ?\GoCardlessSDK\Enums\SortField\PaymentEnum $sort_field;
    public ?\GoCardlessSDK\Enums\Status\PaymentEnum $status;
    public ?string $subscription;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Payments\Get\Query\ChargeDateDTO|null|\SDKGenerator\Runtime\Omitted $charge_date = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Payments\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Currency\BalanceEnum|null|\SDKGenerator\Runtime\Omitted $currency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $include = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mandate = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $scheme = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\SortDirectionEnum|null|\SDKGenerator\Runtime\Omitted $sort_direction = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\SortField\PaymentEnum|null|\SDKGenerator\Runtime\Omitted $sort_field = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Status\PaymentEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $subscription = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($charge_date !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->charge_date = $charge_date;
        }
        if ($created_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_at = $created_at;
        }
        if ($creditor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->creditor = $creditor;
        }
        if ($currency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->currency = $currency;
        }
        if ($customer !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer = $customer;
        }
        if ($include !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include = $include;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($mandate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mandate = $mandate;
        }
        if ($scheme !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->scheme = $scheme;
        }
        if ($sort_direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_direction = $sort_direction;
        }
        if ($sort_field !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_field = $sort_field;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        if ($subscription !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subscription = $subscription;
        }
        $this->validateLevel('request');
    }
}
