<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Refunds;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'created_at' => 'created_at',
            'limit' => 'limit',
            'mandate' => 'mandate',
            'payment' => 'payment',
            'refund_type' => 'refund_type',
        ],
    ];

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\Refunds\Get\Query\CreatedAtDTO $created_at;
    public int|string|null $limit;
    public ?string $mandate;
    public ?string $payment;
    public ?\GoCardlessSDK\Enums\Refund\RefundType $refund_type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Refunds\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mandate = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payment = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Refund\RefundType|null|\SDKGenerator\Runtime\Omitted $refund_type = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($mandate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mandate = $mandate;
        }
        if ($payment !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payment = $payment;
        }
        if ($refund_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->refund_type = $refund_type;
        }
        $this->validateLevel('request');
    }
}
