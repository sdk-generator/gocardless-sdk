<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \GoCardlessSDK\DTO\ListMandateQueryCreatedAt;
use \GoCardlessSDK\Enums\MandateMandateType;
use \SDKRuntime\Request\QueryParams;

final class ListMandateQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    public ListMandateQueryCreatedAt $created_at;

    public string $creditor;

    public string $customer;

    public string $customer_bank_account;

    /** @var string|array<array-key, mixed> */
    public string|array $include;

    public int|string $limit;

    public ?MandateMandateType $mandate_type;

    public ?string $reference;

    /** @var string|array<array-key, mixed> */
    public string|array $scheme;

    /** @var string|array<array-key, mixed> */
    public string|array $status;
}
