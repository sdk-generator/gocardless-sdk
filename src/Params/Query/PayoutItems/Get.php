<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\PayoutItems;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'payout',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\Enums\IncludeDisabledEnum $include_2020_tax_cutover;
    public int|string|null $limit;
    public string $payout;

    public function __construct(string $payout, string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\IncludeDisabledEnum|null|\SDKGenerator\Runtime\Omitted $include_2020_tax_cutover = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($include_2020_tax_cutover !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_2020_tax_cutover = $include_2020_tax_cutover;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->payout = $payout;
        $this->validateLevel('request');
    }
}
