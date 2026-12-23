<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BlockSingleResourceResponse extends DTO
{
    public Block $blocks;
}
