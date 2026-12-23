<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{BlockBlockType, BlockReasonType};
use \SDKRuntime\Models\DTO;

final class CreateBlockBodyBlocks extends DTO
{
    public ?bool $active;

    public BlockBlockType $block_type;

    public ?string $reason_description;

    public BlockReasonType $reason_type;

    public string $resource_reference;
}
