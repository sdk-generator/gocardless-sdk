<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs\Blocks\BlockByRef;

use \GoCardlessSDK\DTOs\Blocks\BlockByRef\Post\Blocks;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public Blocks $blocks;
}
