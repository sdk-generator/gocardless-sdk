<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Collections\StringMap;
use \GoCardlessSDK\DTO\ListPayoutQueryCreatedAt;
use \GoCardlessSDK\Enums\{BalanceCurrency, PayoutPayoutType, PayoutStatus};
use \SDKRuntime\Request\QueryParams;

final class ListPayoutQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListPayoutQueryCreatedAt $created_at;

    public string $creditor;

    public string $creditor_bank_account;

    public BalanceCurrency $currency;

    public int|string $limit;

    public StringMap $metadata;

    public PayoutPayoutType $payout_type;

    public string $reference;

    public PayoutStatus $status;
}
