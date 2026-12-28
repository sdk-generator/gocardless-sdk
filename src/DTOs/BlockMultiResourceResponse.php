<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTOs;

use \GoCardlessSDK\Collections\BlockArray;
use \SDKRuntime\Models\DTO;

final class BlockMultiResourceResponse extends DTO
{
    public BlockArray $blocks;

    public BlockPaginationMeta $meta;
}
