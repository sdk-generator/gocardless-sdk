<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Payouts;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'after' => 'after',
            'before' => 'before',
            'created_at' => 'created_at',
            'creditor' => 'creditor',
            'creditor_bank_account' => 'creditor_bank_account',
            'currency' => 'currency',
            'limit' => 'limit',
            'metadata' => 'metadata',
            'payout_type' => 'payout_type',
            'reference' => 'reference',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
        'metadata' => 'deepObject',
    ];

    public ?string $after;
    public ?string $before;
    public ?\GoCardlessSDK\DTOs\Payouts\Get\Query\CreatedAtDTO $created_at;
    public ?string $creditor;
    public ?string $creditor_bank_account;
    public ?\GoCardlessSDK\Enums\Payout\Currency $currency;
    public int|string|null $limit;
    public ?\GoCardlessSDK\DTOs\Payouts\Get\Query\QueryMetadataMap $metadata;
    public ?\GoCardlessSDK\Enums\Payout\PayoutType $payout_type;
    public ?string $reference;
    public ?\GoCardlessSDK\Enums\Payout\Status $status;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Payouts\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor_bank_account = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payout\Currency|null|\SDKGenerator\Runtime\Omitted $currency = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Payouts\Get\Query\QueryMetadataMap|null|\SDKGenerator\Runtime\Omitted $metadata = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payout\PayoutType|null|\SDKGenerator\Runtime\Omitted $payout_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $reference = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\Payout\Status|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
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
        if ($creditor_bank_account !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->creditor_bank_account = $creditor_bank_account;
        }
        if ($currency !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->currency = $currency;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($metadata !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->metadata = $metadata;
        }
        if ($payout_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payout_type = $payout_type;
        }
        if ($reference !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->reference = $reference;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
