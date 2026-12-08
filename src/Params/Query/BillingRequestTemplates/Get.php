<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\BillingRequestTemplates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'limit' => 'limit',
            'payment_request_scheme' => 'payment_request_scheme',
        ],
    ];

    public ?string $after;
    public ?string $before;
    public int|string|null $limit;
    public ?string $payment_request_scheme;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payment_request_scheme = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($payment_request_scheme !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payment_request_scheme = $payment_request_scheme;
        }
        $this->validateLevel('request');
    }
}
