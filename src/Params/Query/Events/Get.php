<?php

declare(strict_types=1);

namespace GoCardlessSDK\Params\Query\Events;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array SERIALIZATION = [
        'created_at' => 'deepObject',
    ];

    public ?string $action;
    public ?string $after;
    public ?string $before;
    public ?string $billing_request;
    public ?\GoCardlessSDK\DTOs\Events\Get\Query\CreatedAtDTO $created_at;
    public ?string $creditor;
    public ?string $export;
    public ?\GoCardlessSDK\Enums\IncludeResourceTypeEnum $include;
    public ?string $instalment_schedule;
    public int|string|null $limit;
    public ?string $mandate;
    public ?string $outbound_payment;
    public ?string $parent_event;
    public ?string $payer_authorisation;
    public ?string $payment;
    public ?string $payment_account_transaction;
    public ?string $payout;
    public ?string $refund;
    public ?\GoCardlessSDK\Enums\ResourceTypeEnum $resource_type;
    public ?string $scheme_identifier;
    public ?string $subscription;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $action = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $after = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $before = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $billing_request = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\DTOs\Events\Get\Query\CreatedAtDTO|null|\SDKGenerator\Runtime\Omitted $created_at = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $creditor = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $export = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\IncludeResourceTypeEnum|null|\SDKGenerator\Runtime\Omitted $include = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $instalment_schedule = \SDKGenerator\Runtime\Omitted::Value, int|string|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $mandate = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $outbound_payment = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $parent_event = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payer_authorisation = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payment = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payment_account_transaction = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $payout = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $refund = \SDKGenerator\Runtime\Omitted::Value, \GoCardlessSDK\Enums\ResourceTypeEnum|null|\SDKGenerator\Runtime\Omitted $resource_type = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $scheme_identifier = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $subscription = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($action !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->action = $action;
        }
        if ($after !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->after = $after;
        }
        if ($before !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->before = $before;
        }
        if ($billing_request !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->billing_request = $billing_request;
        }
        if ($created_at !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->created_at = $created_at;
        }
        if ($creditor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->creditor = $creditor;
        }
        if ($export !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->export = $export;
        }
        if ($include !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->include = $include;
        }
        if ($instalment_schedule !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->instalment_schedule = $instalment_schedule;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($mandate !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->mandate = $mandate;
        }
        if ($outbound_payment !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->outbound_payment = $outbound_payment;
        }
        if ($parent_event !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->parent_event = $parent_event;
        }
        if ($payer_authorisation !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payer_authorisation = $payer_authorisation;
        }
        if ($payment !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payment = $payment;
        }
        if ($payment_account_transaction !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payment_account_transaction = $payment_account_transaction;
        }
        if ($payout !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->payout = $payout;
        }
        if ($refund !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->refund = $refund;
        }
        if ($resource_type !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resource_type = $resource_type;
        }
        if ($scheme_identifier !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->scheme_identifier = $scheme_identifier;
        }
        if ($subscription !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->subscription = $subscription;
        }
        $this->validateLevel('request');
    }
}
