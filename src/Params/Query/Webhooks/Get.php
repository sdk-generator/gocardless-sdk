<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Webhooks;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'created_at' => 'created_at',
            'is_test' => 'is_test',
            'limit' => 'limit',
            'successful' => 'successful',
        ],
    ];

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\Webhooks\Get\Query\CreatedAtDTO $created_at;
    public string|bool|null $is_test;
    public int|string|null $limit;
    public string|bool|null $successful;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Webhooks\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|bool|null|\SDKGenerator\Runtime\Omitted $is_test = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|bool|null|\SDKGenerator\Runtime\Omitted $successful = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($is_test !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->is_test = $is_test;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($successful !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->successful = $successful;
        }
        $this->validateLevel('request');
    }
}
