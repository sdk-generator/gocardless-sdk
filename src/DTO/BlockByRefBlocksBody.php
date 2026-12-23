<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class BlockByRefBlocksBody extends DTO
{
    public BlockByRefBlocksBodyBlocks $blocks;
}
