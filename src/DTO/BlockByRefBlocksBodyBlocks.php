<?php
declare(strict_types=1);

namespace GoCardlessSDK\DTO;

use \GoCardlessSDK\Enums\{BlockReasonType, BlockReferenceType};
use \SDKRuntime\Models\DTO;

final class BlockByRefBlocksBodyBlocks extends DTO
{
    public ?bool $active;

    public ?string $reason_description;

    public BlockReasonType $reason_type;

    public BlockReferenceType $reference_type;

    public string $reference_value;
}
