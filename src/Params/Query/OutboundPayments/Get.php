<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\OutboundPayments;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?string $after;
    public ?string $before;
    public ?string $created_from;
    public ?string $created_to;
    public int|string|null $limit;
    public ?\GoCardlessSDK\Enums\Status\OutboundPaymentEnum $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_from = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $created_to = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Status\OutboundPaymentEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($created_from !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_from = $created_from;
        }
        if ($created_to !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_to = $created_to;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
