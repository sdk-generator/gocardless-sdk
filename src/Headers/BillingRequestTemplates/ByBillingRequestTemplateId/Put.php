<?php

declare(strict_types=1);

namespace GoCardlessSDK\Headers\BillingRequestTemplates\ByBillingRequestTemplateId;

final class Put extends \SDKGenerator\Runtime\Headers
{
    public const array REQUIRED_FIELDS = [
        'GoCardlessVersion',
    ];

    #[\SDKGenerator\Runtime\Wire('GoCardless-Version')]
    public string $GoCardlessVersion;

    public function __construct(string $GoCardlessVersion)
    {
        $this->GoCardlessVersion = $GoCardlessVersion;
        $this->validateLevel('request');
    }
}
