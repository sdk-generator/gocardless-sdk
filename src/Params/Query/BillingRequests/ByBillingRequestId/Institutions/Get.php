<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\BillingRequests\ByBillingRequestId\Institutions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'country_code',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $country_code;
    public ?string $ids;
    public ?\GoCardlessSDK\Enums\IncludeDisabledEnum $include_disabled;
    public ?string $search;

    public function __construct(string $country_code, string|null|\SDKGenerator\Runtime\Omitted $ids = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\IncludeDisabledEnum|null|\SDKGenerator\Runtime\Omitted $include_disabled = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $search = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->country_code = $country_code;
        if ($ids !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->ids = $ids;
        }
        if ($include_disabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_disabled = $include_disabled;
        }
        if ($search !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->search = $search;
        }
        $this->validateLevel('request');
    }
}
