<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListCreditorBankAccountQueryCreatedAt;
use \SDKRuntime\Request\QueryParams;

final class ListCreditorBankAccountQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListCreditorBankAccountQueryCreatedAt $created_at;

    public string $creditor;

    public string|bool $enabled;

    public int|string $limit;
}
