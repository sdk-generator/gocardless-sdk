<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Mandates;

use \GoCardlessSDK\DTOs\Mandates\Post\Mandates;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Mandates $mandates;
}
