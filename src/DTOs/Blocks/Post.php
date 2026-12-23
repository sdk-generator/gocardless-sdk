<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Blocks;

use \GoCardlessSDK\DTOs\Blocks\Post\Blocks;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Blocks $blocks;
}
