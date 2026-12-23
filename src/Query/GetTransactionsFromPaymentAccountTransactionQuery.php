<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\Enums\PaymentAccountTransactionDirection;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetTransactionsFromPaymentAccountTransactionQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public PaymentAccountTransactionDirection $direction;

    public int|string $limit;

    #[Required]
    public string $value_date_from;

    #[Required]
    public string $value_date_to;
}
