<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Payments;

use \GoCardlessSDK\DTOs\Payments\Post\Payments;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Payments $payments;
}
