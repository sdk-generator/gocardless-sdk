<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Payments;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'charge_date' => 'charge_date',
            'created_at' => 'created_at',
            'creditor' => 'creditor',
            'currency' => 'currency',
            'customer' => 'customer',
            'include' => 'include_',
            'limit' => 'limit',
            'mandate' => 'mandate',
            'scheme' => 'scheme',
            'sort_direction' => 'sort_direction',
            'sort_field' => 'sort_field',
            'status' => 'status',
            'subscription' => 'subscription',
        ],
    ];

    protected const array SERIALIZATION = [
        'charge_date' => 'deepObject',
        'created_at' => 'deepObject',
    ];

    protected const array PROPERTY_MAP = [
        'include' => 'include_',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'include_' => 'include',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\Payments\Get\Query\ChargeDateDTO $charge_date;
    public ?\GoCardlessSDK\DTOs\Payments\Get\Query\CreatedAtDTO $created_at;
    public ?string $creditor;
    public ?\GoCardlessSDK\Enums\Payment\Currency $currency;
    public ?string $customer;
    public ?string $include_;
    public int|string|null $limit;
    public ?string $mandate;
    public ?string $scheme;
    public ?\GoCardlessSDK\Enums\Payment\SortDirection $sort_direction;
    public ?\GoCardlessSDK\Enums\Payment\SortField $sort_field;
    public ?\GoCardlessSDK\Enums\Payment\Status $status;
    public ?string $subscription;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Payments\Get\Query\ChargeDateDTO|null|\SDKGenerator\Runtime\Omitted $charge_date = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Payments\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payment\Currency|null|\SDKGenerator\Runtime\Omitted $currency = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mandate = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $scheme = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payment\SortDirection|null|\SDKGenerator\Runtime\Omitted $sort_direction = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payment\SortField|null|\SDKGenerator\Runtime\Omitted $sort_field = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payment\Status|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $subscription = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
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
