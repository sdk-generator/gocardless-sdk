<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Collections\StringMap;
use \GoCardlessSDK\DTOs\Payouts\Get\Query\CreatedAt;
use \GoCardlessSDK\Enums\{PayoutCurrency, PayoutPayoutType, PayoutStatus};
use \SDKRuntime\Request\QueryParams;

final class ListPayoutQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public CreatedAt $created_at;

    public string $creditor;

    public string $creditor_bank_account;

    public PayoutCurrency $currency;

    public int|string $limit;

    public StringMap $metadata;

    public PayoutPayoutType $payout_type;

    public string $reference;

    public PayoutStatus $status;
}
