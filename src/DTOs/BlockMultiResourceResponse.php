<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BlockMultiResourceResponseBlocks;
use \SDKRuntime\Models\DTO;

final class BlockMultiResourceResponse extends DTO
{
    public BlockMultiResourceResponseBlocks $blocks;

    public BlockPaginationMeta $meta;
}
