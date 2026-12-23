<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListEventQueryCreatedAt;
use \GoCardlessSDK\Enums\{EventIncludeResourceType, EventResourceType};
use \SDKRuntime\Request\QueryParams;

final class ListEventQuery extends QueryParams
{
    public string $action;

    public ?string $after;

    public ?string $before;

    public string $billing_request;

    public ListEventQueryCreatedAt $created_at;

    public string $creditor;

    public string $export;

    public EventIncludeResourceType $include;

    public string $instalment_schedule;

    public int|string $limit;

    public string $mandate;

    public string $outbound_payment;

    public string $parent_event;

    public string $payer_authorisation;

    public string $payment;

    public string $payment_account_transaction;

    public string $payout;

    public string $refund;

    public EventResourceType $resource_type;

    public string $scheme_identifier;

    public string $subscription;
}
