<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\OutboundPaymentImportEntries;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'outbound_payment_import',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'limit' => 'limit',
            'outbound_payment_import' => 'outbound_payment_import',
        ],
    ];

    public ?string $after;
    public ?string $before;
    public int|string|null $limit;
    public string $outbound_payment_import;

    public function __construct(string $outbound_payment_import, string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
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
        $this->outbound_payment_import = $outbound_payment_import;
        $this->validateLevel('request');
    }
}
