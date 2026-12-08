<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Institutions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'branch_code' => 'branch_code',
            'country_code' => 'country_code',
            'feature' => 'feature',
            'include_disabled' => 'include_disabled',
            'scheme' => 'scheme',
        ],
    ];

    public ?string $branch_code;
    public ?string $country_code;
    public ?string $feature;
    public ?\GoCardlessSDK\Enums\Institution\IncludeDisabled $include_disabled;
    public ?string $scheme;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $branch_code = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $country_code = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $feature = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Institution\IncludeDisabled|null|\SDKGenerator\Runtime\Omitted $include_disabled = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $scheme = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($branch_code !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->branch_code = $branch_code;
        }
        if ($country_code !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->country_code = $country_code;
        }
        if ($feature !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->feature = $feature;
        }
        if ($include_disabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include_disabled = $include_disabled;
        }
        if ($scheme !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->scheme = $scheme;
        }
        $this->validateLevel('request');
    }
}
