<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\PaymentAccounts\ByPaymentAccountTransactionId\Transactions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'value_date_from',
        'value_date_to',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'direction' => 'direction',
            'limit' => 'limit',
            'value_date_from' => 'value_date_from',
            'value_date_to' => 'value_date_to',
        ],
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\Enums\Payment\AccountTransactionDirection $direction;
    public int|string|null $limit;
    public string $value_date_from;
    public string $value_date_to;

    public function __construct(string $value_date_from, string $value_date_to, string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payment\AccountTransactionDirection|null|\SDKGenerator\Runtime\Omitted $direction = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($direction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->direction = $direction;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->value_date_from = $value_date_from;
        $this->value_date_to = $value_date_to;
        $this->validateLevel('request');
    }
}
