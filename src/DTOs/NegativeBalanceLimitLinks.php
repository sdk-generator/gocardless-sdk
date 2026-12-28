<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class NegativeBalanceLimitLinks extends DTO
{
    public string $creator_user;

    public string $creditor;
}
