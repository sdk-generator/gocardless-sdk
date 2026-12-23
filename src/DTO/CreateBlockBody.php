<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \SDKRuntime\Models\DTO;

final class CreateBlockBody extends DTO
{
    public CreateBlockBodyBlocks $blocks;
}
