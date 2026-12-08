<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Blocks;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'block_type' => 'block_type',
            'created_at' => 'created_at',
            'limit' => 'limit',
            'reason_type' => 'reason_type',
        ],
    ];

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\Enums\Block\BlockType $block_type;
    public ?\GoCardlessSDK\DTOs\Blocks\Get\Query\CreatedAtDTO $created_at;
    public int|string|null $limit;
    public ?\GoCardlessSDK\Enums\Block\ReasonType $reason_type;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Block\BlockType|null|\SDKGenerator\Runtime\Omitted $block_type = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Blocks\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Block\ReasonType|null|\SDKGenerator\Runtime\Omitted $reason_type = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($block_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->block_type = $block_type;
        }
        if ($created_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_at = $created_at;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($reason_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reason_type = $reason_type;
        }
        $this->validateLevel('request');
    }
}
