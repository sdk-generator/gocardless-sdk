<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Customers;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
    ];

    public ?\GoCardlessSDK\Enums\IncludeDisabledEnum $action_required;
    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\Customers\Get\Query\CreatedAtDTO $created_at;
    public ?\GoCardlessSDK\Enums\Currency\BalanceEnum $currency;
    public int|string|null $limit;
    public ?\GoCardlessSDK\Enums\SortDirectionEnum $sort_direction;
    public ?\GoCardlessSDK\Enums\SortField\CustomerEnum $sort_field;

    public function __construct(\GoCardlessSDK\Enums\IncludeDisabledEnum|null|\SDKGenerator\Runtime\Omitted $action_required = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Customers\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Currency\BalanceEnum|null|\SDKGenerator\Runtime\Omitted $currency = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\SortDirectionEnum|null|\SDKGenerator\Runtime\Omitted $sort_direction = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\SortField\CustomerEnum|null|\SDKGenerator\Runtime\Omitted $sort_field = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($action_required !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->action_required = $action_required;
        }
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($created_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_at = $created_at;
        }
        if ($currency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->currency = $currency;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($sort_direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_direction = $sort_direction;
        }
        if ($sort_field !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sort_field = $sort_field;
        }
        $this->validateLevel('request');
    }
}
