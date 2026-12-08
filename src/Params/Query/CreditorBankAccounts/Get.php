<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\CreditorBankAccounts;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'created_at' => 'created_at',
            'creditor' => 'creditor',
            'enabled' => 'enabled',
            'limit' => 'limit',
        ],
    ];

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\CreditorBankAccounts\Get\Query\CreatedAtDTO $created_at;
    public ?string $creditor;
    public string|bool|null $enabled;
    public int|string|null $limit;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\CreditorBankAccounts\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, string|bool|null|\SDKGenerator\Runtime\Omitted $enabled = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($created_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_at = $created_at;
        }
        if ($creditor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->creditor = $creditor;
        }
        if ($enabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->enabled = $enabled;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        $this->validateLevel('request');
    }
}
