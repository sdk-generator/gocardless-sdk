<?php

declare(strict_types=1);

namespace GoCardlessSDK\Headers\BillingRequests\ByBillingRequestId\Actions\CollectCustomerDetails;

final class Post extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'GoCardlessVersion',
    ];
    public const array OPERATION_FIELDS = [
        'header' => [
            'GoCardless-Version' => 'GoCardlessVersion',
        ],
    ];

    protected const array PROPERTY_MAP = [
        'GoCardless-Version' => 'GoCardlessVersion',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'GoCardlessVersion' => 'GoCardless-Version',
    ];

    public string $GoCardlessVersion;

    public function __construct(string $GoCardlessVersion)
    {
        $this->GoCardlessVersion = $GoCardlessVersion;
        $this->validateLevel('request');
    }
}
