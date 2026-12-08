<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Mandates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'created_at' => 'created_at',
            'creditor' => 'creditor',
            'customer' => 'customer',
            'customer_bank_account' => 'customer_bank_account',
            'include' => 'include_',
            'limit' => 'limit',
            'mandate_type' => 'mandate_type',
            'reference' => 'reference',
            'scheme' => 'scheme',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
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
    public ?\GoCardlessSDK\DTOs\Mandates\Get\Query\CreatedAtDTO $created_at;
    public ?string $creditor;
    public ?string $customer;
    public ?string $customer_bank_account;
    public ?string $include_;
    public int|string|null $limit;
    public ?\GoCardlessSDK\Enums\Mandates\Get\Query\MandateTypeEnum $mandate_type;
    public ?string $reference;
    public ?string $scheme;
    public ?string $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Mandates\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $customer_bank_account = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $include_ = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Mandates\Get\Query\MandateTypeEnum|null|\SDKGenerator\Runtime\Omitted $mandate_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $reference = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $scheme = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($created_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_at = $created_at;
        }
        if ($creditor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->creditor = $creditor;
        }
        if ($customer !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer = $customer;
        }
        if ($customer_bank_account !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->customer_bank_account = $customer_bank_account;
        }
        if ($include_ !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_ = $include_;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($mandate_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mandate_type = $mandate_type;
        }
        if ($reference !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reference = $reference;
        }
        if ($scheme !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->scheme = $scheme;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
