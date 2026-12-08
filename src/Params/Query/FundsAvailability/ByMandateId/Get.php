<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\FundsAvailability\ByMandateId;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'amount' => 'amount',
        ],
    ];

    public ?string $amount;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $amount = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($amount !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->amount = $amount;
        }
        $this->validateLevel('request');
    }
}
