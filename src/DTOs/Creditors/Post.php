<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Creditors;

use \GoCardlessSDK\DTOs\Creditors\Post\Creditors;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Creditors $creditors;
}
