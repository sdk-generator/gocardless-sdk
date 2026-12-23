<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Refunds;

use \GoCardlessSDK\DTOs\Refunds\Post\Refunds;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Refunds $refunds;
}
