<?php
declare(strict_types=1);

namespace GoCardlessSDK\Query\VerificationDetails;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public ?string $after;

    public ?string $before;

    #[Required]
    public string $creditor;

    public int|string $limit;
}
