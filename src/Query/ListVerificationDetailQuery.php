<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class ListVerificationDetailQuery extends QueryParams
{
    public ?string $after;

    public ?string $before;

    #[Required]
    public string $creditor;

    public int|string $limit;
}
