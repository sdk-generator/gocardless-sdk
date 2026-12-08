<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\CurrencyExchangeRates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'limit' => 'limit',
            'source' => 'source',
            'target' => 'target',
        ],
    ];

    public ?string $after;
    public ?string $before;
    public int|string|null $limit;
    public ?string $source;
    public ?string $target;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $source = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $target = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($source !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->source = $source;
        }
        if ($target !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->target = $target;
        }
        $this->validateLevel('request');
    }
}
