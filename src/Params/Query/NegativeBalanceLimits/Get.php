<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\NegativeBalanceLimits;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $after;
    public ?string $before;
    public ?string $creditor;
    public ?\GoCardlessSDK\Enums\Currency\BalanceEnum $currency;
    public int|string|null $limit;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Currency\BalanceEnum|null|\SDKGenerator\Runtime\Omitted $currency = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($creditor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->creditor = $creditor;
        }
        if ($currency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->currency = $currency;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}
