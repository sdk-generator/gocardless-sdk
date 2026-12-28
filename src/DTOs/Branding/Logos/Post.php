<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Branding\Logos;

use \GoCardlessSDK\DTOs\Branding\Logos\Post\Logos;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Logos $logos;
}
